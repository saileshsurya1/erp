<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../workflownotif.php');
include_once('../../approvalmatrixfunction.php');
include_once("../../erp_reports/all_activity/function.php");
require_once('../../new_header.php');
include('mng_function.php');

if (isset($_GET['id'])) // Fetch query w.r.t `id` 
{
    $id = $_GET['id'];
    $fetch = mysqli_query($con, "SELECT `id` FROM `prj_vendor` WHERE `id`=" . $id);
    $row = mysqli_fetch_object($fetch);
}
$created_by = $_SESSION['ERP_SESS_ID'];
$created_on = date('Y-m-d H:i:s');
//update
if (isset($_POST['upcstmrsbmt'])) {
    try {

        if (!mysqli_begin_transaction($con)) {
            throw new Exception("Failed to start transaction: " . mysqli_error($con));
        }

        $id = $_GET['id'];
        $subtype = $_GET['subtype'];
        $group_type = mysqli_real_escape_string($con, $_POST['group_type']);
        $group_subtype = mysqli_real_escape_string($con, $_POST['group_subtype']);
        $cstmrtype = mysqli_real_escape_string($con, $_POST['cstmrtype']);
        $prmcontact = mysqli_real_escape_string($con, $_POST['prmcontact']);
        $companynm = mysqli_real_escape_string($con, $_POST['companynm']);
        $cusmail = mysqli_real_escape_string($con, $_POST['cusmail']);
        $workph = mysqli_real_escape_string($con, $_POST['workph']);
        $mobileno = mysqli_real_escape_string($con, $_POST['mobileno']);
        $dsgntn = mysqli_real_escape_string($con, $_POST['dsgntn']);
        $dprtmnt = mysqli_real_escape_string($con, $_POST['dprtmnt']);
        $website = mysqli_real_escape_string($con, $_POST['website']);
        $gsttreat = mysqli_real_escape_string($con, $_POST['gsttreat']);
        $gstin = mysqli_real_escape_string($con, $_POST['gstin']);
        // Get Subtype Name santosh
        $subtype_sql = mysqli_query($con, "SELECT `subtypenm` FROM `fin_grouping_subtype` WHERE `id`='$group_subtype'");
        if (!$subtype_sql) {
            throw new Exception(mysqli_error($con));
        }
        $subtype_name_sql = $subtype_sql->fetch_assoc();
        $subtype_name = $subtype_name_sql['subtypenm'];
        if ($_POST['gstin_attach_u'] != '' && $_FILES['gstin_attach']['name'] == FALSE) //For File update with existing value
        {
            $gstin_attach = $_POST['gstin_attach_u']; // hidden value
        } else {
            // Upload new file
            if ($_FILES['gstin_attach']['name'] != '') {
                $uploadResult = uploadCustomerAttachment(
                    $_FILES['gstin_attach'],
                    __DIR__ . '/../customer_attach/gst_attach/',
                    array('jpg', 'jpeg', 'png', 'pdf')
                );

                if (!$uploadResult['status']) {
                    throw new Exception('GSTIN Attachment: ' . $uploadResult['error']);
                }

                $gstin_attach = $uploadResult['filename'];
                $uploadedFiles[] = __DIR__ . '/../customer_attach/gst_attach/' . $gstin_attach;

                if (!empty($_POST['gstin_attach_u'])) {
                    @unlink(
                        __DIR__ . '/../customer_attach/gst_attach/' .
                            $_POST['gstin_attach_u']
                    );
                }
            } else {
                $gstin_attach = '';
            }
        }
        // else {
        //     if ($_FILES['gstin_attach']['name'] != '') { // for new file insert with previous data exist
        //         $extq = pathinfo($_FILES['gstin_attach']['name'], PATHINFO_EXTENSION);
        //         $gstin_attach = time() . rand(1000, 9999) . '.' . $extq;
        //         $appntupl = move_uploaded_file($_FILES["gstin_attach"]["tmp_name"], '../customer_attach/gst_attach/' . $gstin_attach);
        //     } else {
        //         $gstin_attach = '';
        //     }
        // }
        if ($_POST['pan_attach_u'] != '' && $_FILES['pan_attach']['name'] == FALSE) //For File update with existing value
        {
            $pan_attach = $_POST['pan_attach_u']; // hidden value
        } else {
            // Upload new file
            if ($_FILES['pan_attach']['name'] != '') {
                $uploadResult = uploadCustomerAttachment(
                    $_FILES['pan_attach'],
                    __DIR__ . '/../customer_attach/pan_attach/',
                    array('jpg', 'jpeg', 'png', 'pdf')
                );

                if (!$uploadResult['status']) {
                    throw new Exception('PAN/TAN Attachment: ' . $uploadResult['error']);
                }

                $pan_attach = $uploadResult['filename'];
                $uploadedFiles[] = __DIR__ . '/../customer_attach/pan_attach/' . $pan_attach;

                if (!empty($_POST['pan_attach_u'])) {
                    @unlink(
                        __DIR__ . '/../customer_attach/pan_attach/' .
                            $_POST['pan_attach_u']
                    );
                }
            } else {
                $pan_attach = '';
            }
        }
        // else {

        //     if ($_FILES['pan_attach']['name'] != '') {
        //         $extn = pathinfo($_FILES['pan_attach']['name'], PATHINFO_EXTENSION);
        //         $pan_attach = time() . rand(1000, 9999) . '.' . $extn;
        //         $appntupl = move_uploaded_file($_FILES["pan_attach"]["tmp_name"], '../customer_attach/pan_attach/' . $pan_attach);
        //     } else {
        //         $pan_attach = '';
        //     }
        // }
        $pan_or_tan_prefer = mysqli_real_escape_string($con, $_POST['pan_or_tan_prefer']);
        if (strtolower($pan_or_tan_prefer) == "tan") {
            $pan_or_tan_prefer = '1';
        } else {
            $pan_or_tan_prefer = '0';
        }
        $pan = mysqli_real_escape_string($con, $_POST['pan']);
        $tan = mysqli_real_escape_string($con, $_POST['tan']);
        $supplyplace = mysqli_real_escape_string($con, $_POST['supplyplace']);
        $taxprefer = mysqli_real_escape_string($con, $_POST['taxprefer']);

        if ($taxprefer == "Taxable") {
            $exmrsn = '';
        } else {
            $exmrsn = mysqli_real_escape_string($con, $_POST['exmrsn']);
        }
        $bilattn = mysqli_real_escape_string($con, $_POST['bilattn']);
        $bilcntry = mysqli_real_escape_string($con, $_POST['bilcntry']);
        $biladd = mysqli_real_escape_string($con, $_POST['biladd']);
        $bilcity = mysqli_real_escape_string($con, $_POST['bilcity']);
        $bilstate = mysqli_real_escape_string($con, $_POST['bilstate']);
        $bilzip = mysqli_real_escape_string($con, $_POST['bilzip']);
        $bilphone = mysqli_real_escape_string($con, $_POST['bilphone']);
        $bilfax = mysqli_real_escape_string($con, $_POST['bilfax']);
        $shpattn = mysqli_real_escape_string($con, $_POST['shpattn']);
        $shpcntry = mysqli_real_escape_string($con, $_POST['shpcntry']);
        $shpadd = mysqli_real_escape_string($con, $_POST['shpadd']);
        $shpcity = mysqli_real_escape_string($con, $_POST['shpcity']);
        $shpstate = mysqli_real_escape_string($con, $_POST['shpstate']);
        $shpzip = mysqli_real_escape_string($con, $_POST['shpzip']);
        $shpphone = mysqli_real_escape_string($con, $_POST['shpphone']);
        $shpfax = mysqli_real_escape_string($con, $_POST['shpfax']);
        $stage_no = '0';
        $vendor_status = '0';
        // BAnk Details santosh
        $accunt_type = mysqli_real_escape_string($con, $_POST['accunt_type']);
        if ($accunt_type == 'Domestic') {
            $account_no = mysqli_real_escape_string($con, $_POST['domtic_account_no']);
            $banknm = mysqli_real_escape_string($con, $_POST['domtic_banknm']);
            $branchnam = mysqli_real_escape_string($con, $_POST['domtic_branchnam']);
            $domtic_ifsc = mysqli_real_escape_string($con, $_POST['domtic_ifsc']);
            $swift_code = '';
        } else {
            $account_no = mysqli_real_escape_string($con, $_POST['intrntnal_account_no']);
            $banknm = mysqli_real_escape_string($con, $_POST['intrntnal_banknm']);
            $branchnam = mysqli_real_escape_string($con, $_POST['intrntnal_branchnam']);
            $domtic_ifsc = '';
            $swift_code = mysqli_real_escape_string($con, $_POST['swift_code']);
        }
        if (!empty($domtic_ifsc)) {
            if (!preg_match('/^[A-Z]{4}0[A-Z0-9]{6}$/', $domtic_ifsc)) {
                echo '<script> alert("Invalid IFSC Code format."); window.location.href = "add_creditor.php";</script>';
                exit;
            }
        } else if (!empty($swift_code)) {
            if (!preg_match('/^[A-Z]{4}[A-Z]{2}[A-Z0-9]{2}([A-Z0-9]{3})?$/', $swift_code)) {
                echo '<script> alert("Invalid SWIFT Code format."); window.location.href = "add_creditor.php"; </script>';
                exit;
            }
        }

        $bnkdtls_attch = '';
        if (!empty($_FILES['bnkdtls_attch']['name'])) {
            $uploadResult = uploadCustomerAttachment(
                $_FILES['bnkdtls_attch'],
                __DIR__ . '/../customer_attach/bank_attach/',
                array('jpg', 'jpeg', 'png')
            );
            if (!$uploadResult['status']) {
                throw new Exception('Bank Attachment: ' . $uploadResult['error']);
            }
            $bnkdtls_attch = $uploadResult['filename'];
            $uploadedFiles[] = __DIR__ . '/../customer_attach/bank_attach/' . $bnkdtls_attch;
            // Delete old file after successful upload
            if (!empty($_POST['old_bnkdtls_attch'])) {
                @unlink(
                    __DIR__ . '/../customer_attach/bank_attach/' .
                        $_POST['old_bnkdtls_attch']
                );
            }
        } elseif (!empty($_POST['old_bnkdtls_attch'])) {
            // Keep existing file
            $bnkdtls_attch = $_POST['old_bnkdtls_attch'];
        } else {
            // Mandatory field
            throw new Exception('Bank Attachment is required.');
        }

        // if (!empty($_FILES['bnkdtls_attch']['name'])) {

        //     $bnkfile = pathinfo($_FILES['bnkdtls_attch']['name'], PATHINFO_FILENAME);
        //     $bnkext  = pathinfo($_FILES['bnkdtls_attch']['name'], PATHINFO_EXTENSION);
        //     $bnkdtls_attch = $bnkfile . '-' . time() . '.' . $bnkext;
        //     move_uploaded_file(
        //         $_FILES["bnkdtls_attch"]["tmp_name"],
        //         '../customer_attach/bank_attach/' . $bnkdtls_attch
        //     );

        //     // Optional: delete old file
        //     if (!empty($_POST['old_bnkdtls_attch'])) {
        //         @unlink('../customer_attach/bank_attach/' . $_POST['old_bnkdtls_attch']);
        //     }
        // } else {
        //     $bnkdtls_attch = $_POST['old_bnkdtls_attch'];
        // }

        $bhimscrnshot_attch = '';
        if (!empty($_FILES['bhimscrnshot_attch']['name'])) {

            $uploadResult = uploadCustomerAttachment(
                $_FILES['bhimscrnshot_attch'],
                __DIR__ . '/../customer_attach/bank_attach/',
                array('jpg', 'jpeg', 'png')
            );

            if (!$uploadResult['status']) {
                throw new Exception('BHIM Screenshot Attachment: ' . $uploadResult['error']);
            }

            $bhimscrnshot_attch = $uploadResult['filename'];

            $uploadedFiles[] = __DIR__ . '/../customer_attach/bank_attach/' . $bhimscrnshot_attch;

            // Delete old file after successful upload
            if (!empty($_POST['old_bhimscrnshot_attch'])) {
                @unlink(
                    __DIR__ . '/../customer_attach/bank_attach/' .
                        $_POST['old_bhimscrnshot_attch']
                );
            }
        } elseif (!empty($_POST['old_bhimscrnshot_attch'])) {
            // Keep existing file
            $bhimscrnshot_attch = $_POST['old_bhimscrnshot_attch'];
        } else {
            // Mandatory field
            throw new Exception('BHIM Screenshot Attachment is required.');
        }

        // if (!empty($_FILES['bhimscrnshot_attch']['name'])) {

        //     $bhim_file = pathinfo($_FILES['bhimscrnshot_attch']['name'], PATHINFO_FILENAME);
        //     $bhim_ext  = pathinfo($_FILES['bhimscrnshot_attch']['name'], PATHINFO_EXTENSION);

        //     $bhimscrnshot_attch = $bhim_file . '-' . time() . '.' . $bhim_ext;

        //     move_uploaded_file(
        //         $_FILES["bhimscrnshot_attch"]["tmp_name"],
        //         '../customer_attach/bank_attach/' . $bhimscrnshot_attch
        //     );

        //     // Optional: delete old file
        //     if (!empty($_POST['old_bhimscrnshot_attch'])) {
        //         @unlink('../customer_attach/bank_attach/' . $_POST['old_bhimscrnshot_attch']);
        //     }
        // } else {
        //     // Keep old image if no new image is uploaded
        //     $bhimscrnshot_attch = $_POST['old_bhimscrnshot_attch'];
        // }


        $reqmsg = mysqli_real_escape_string($con, $_POST['reqmsg']);
        $creation_on = date('Y-m-d');
        //bank details

        $query = "UPDATE `prj_vendor` SET `group_type`='$group_type',`group_subtype`='$group_subtype',`cstmrtype`='$cstmrtype',`vendor_name`='$companynm',`vendor_contact`='$workph',`vendor_altno`='$mobileno',`vendor_mail`='$cusmail',`contact_name`='$prmcontact',`desgn`='$dsgntn',`dprtmnt`='$dprtmnt',`website`='$website',`gsttreat`='$gsttreat',`tin_no`='$gstin',`gstin_attach`='$gstin_attach',`pan_or_tan_prefer`='$pan_or_tan_prefer',`vendor_pan`='$pan',`vendor_tan`='$tan',`pan_attach`='$pan_attach',`supplyplace`='$supplyplace',`taxprefer`='$taxprefer',`exmrsn`='$exmrsn',`bilattn`='$bilattn',`bilcntry`='$bilcntry',`vendor_address`='$biladd',`bilcity`='$bilcity',`bilstate`='$bilstate',`bilphone`='$bilphone',`bilfax`='$bilfax',`pin`='$bilzip',`shpattn`='$shpattn',`shpcntry`='$shpcntry',`shpadd`='$shpadd',`shpcity`='$shpcity',`shpstate`='$shpstate',`shpzip`='$shpzip',`shpphone`='$shpphone',`shpfax`='$shpfax',`stage_no`='$stage_no',`vendor_status`='$vendor_status' WHERE `id`=" . $id;
        $sql = mysqli_query($con, $query);
        if (!$sql) {
            throw new Exception(mysqli_error($con));
        }

        if ($sql) {
            // ===========================================
            // Reflect In Ledger Linking || Santosh
            // ===========================================
            if (!empty($pan)) {
                $pan_tan_type = '0';
                $pan_tan      = $pan;
            } elseif (!empty($tan)) {
                $pan_tan_type = '1';
                $pan_tan      = $tan;
            } else {
                $pan_tan_type = '';
                $pan_tan      = '';
            }

            // Check PAN/TAN for the same creditor
            $ledger_qry = mysqli_query($con, "SELECT id FROM fin_ledger_linking WHERE pan_tan_no != '' AND pan_tan_no = '$pan_tan' AND cred_cust_id = '$id' AND from_where = '$group_subtype' AND status != 6");

            if (!$ledger_qry) {
                throw new Exception(mysqli_error($con));
            }

            if (mysqli_num_rows($ledger_qry) > 0) {

                // UPDATE
                $fetch_ledger = mysqli_fetch_object($ledger_qry);

                $main_query = mysqli_query($con, "UPDATE fin_ledger_linking SET comp_name='$companynm', pan_tan='$pan_tan_type', pantan_attmt='$pan_attach', gst_treat='$gsttreat', gst_no='$gstin', gst_attmt='$gstin_attach', biz_place='$biladd', cont_person='$prmcontact', conn_no='$workph', desig='$dsgntn', cont_no='$mobileno', status='0', stage='0', created_by='$created_by' WHERE id='$fetch_ledger->id'");

                if (!$main_query) {
                    throw new Exception(mysqli_error($con));
                }

                $remark        = "Request Raised";
                $status        = 0;
                $stage_no      = 0;
                $hold_days     = 0;
                $hold_end_date = "0000-00-00";
                $ip_address    = $_SERVER['REMOTE_ADDR'];

                $history_sql = mysqli_query($con, "INSERT INTO `fin_ledger_linking_history`(`parent_id`,`msg`,`sts_remark`,`approve_by`,`status`,`stage`,`hold_days`,`hold_end_dt`,`approve_date`,`appv_ip`,`group_id`) VALUES ('$fetch_ledger->id','$reqmsg','$remark','$created_by','$status','$stage_no','$hold_days','$hold_end_date','$created_on', '$ip_address','1')");
                if (!$history_sql) {
                    throw new Exception(mysqli_error($con));
                }
            } else {

                // Check whether PAN/TAN exists for any other creditor
                $duplicate_qry = mysqli_query($con, "SELECT id FROM  fin_ledger_linking WHERE pan_tan_no != '' AND pan_tan_no = '$pan_tan' AND status != 6");

                if (!$duplicate_qry) {
                    throw new Exception(mysqli_error($con));
                }

                if (mysqli_num_rows($duplicate_qry) == 0) {

                    list($org_id, $prj_id, $subprj_id) = getPrjSubprj($con, $created_by);
                    // INSERT new record
                    $main_query = mysqli_query($con, "INSERT INTO `fin_ledger_linking` (`comp_name`,`pan_tan`,`pan_tan_no`,`pantan_attmt`,`gst_treat`,`gst_no`,`gst_attmt`,`biz_place`,`cont_person`,`conn_no`,`desig`,`cont_no`,`status`,`stage`,`created_by`,`org_id`,`prj_id`,`subprj_id`,`created_on`,`cred_cust_id`,`from_where`) VALUES ('$companynm','$pan_tan_type','$pan_tan','$pan_attach','$gsttreat','$gstin','$gstin_attach','$biladd','$prmcontact','$workph','$dsgntn','$mobileno','0','0','$created_by','$org_id','$prj_id','$subprj_id','$created_on','$id','$group_subtype')");

                    if (!$main_query) {
                        throw new Exception(mysqli_error($con));
                    }

                    $remark        = "Request Raised";
                    $status        = 0;
                    $stage_no      = 0;
                    $hold_days     = 0;
                    $hold_end_date = "0000-00-00";
                    $ip_address    = $_SERVER['REMOTE_ADDR'];

                    $history_sql = mysqli_query($con, "INSERT INTO `fin_ledger_linking_history`(`parent_id`,`msg`,`sts_remark`,`approve_by`,`status`,`stage`,`hold_days`,`hold_end_dt`,`approve_date`,`appv_ip`,`group_id`) VALUES ('$last_ledgerId','$reqmsg','$remark','$created_by','$status','$stage_no','$hold_days','$hold_end_date','$created_on', '$ip_address','1')");
                    if (!$history_sql) {
                        throw new Exception(mysqli_error($con));
                    }
                }
            }
            // ===========================================
            // End
            //============================================ 

            $bank_sql1 = mysqli_query($con, "SELECT * FROM `creditor_bank_details` WHERE `parent_id` = '$id' and `subtype` = '$group_subtype'");
            if (!$bank_sql1) {
                throw new Exception(mysqli_error($con));
            }
            $row1 = mysqli_fetch_assoc($bank_sql1);

            if (!mysqli_query($con, "UPDATE `creditor_bank_details` set `subtype` = '$group_subtype', `subtype_name` ='$subtype_name' , `accunt_type` = '$accunt_type', `account_no` = '$account_no', `banknm` = '$banknm', `branchnam` ='$branchnam' , `domtic_ifsc` ='$domtic_ifsc' , `swift_code` ='$swift_code', `bnkdtls_attch` = '$bnkdtls_attch', `bhimscrnshot_attch` = '$bhimscrnshot_attch', `reqmsg` = '$reqmsg', `created_by` = '$created_by' WHERE `id` = '{$row1["id"]}'")) {
                throw new Exception(mysqli_error($con));
            }
        }
        $last_id = mysqli_insert_id($con);
        $hold_days = '0';
        $created_by = $_SESSION['ERP_SESS_ID'];
        $message = "Vendor is updated and pending for Approval in your side. ";
        $remark = "Request Updated";
        $stage_no = '0';
        $hold_end_date = '0000-00-00';
        $created_at = date("Y-m-d H:i:s");
        $table_name = "prj_vendor";
        $type = "Vendor";
        $ip_address = $_SERVER['REMOTE_ADDR'];

        $updt_history_query = "INSERT INTO `prj_creditor_history_details`(`parent_id`, `message`, `hold_days`, `created_at`, `hold_end_date`, `created_by`, `remarks`, `stage_no`, `act_status`, `type`, `table_name`, `ip_address`) VALUES ('$id', '$message', '$hold_days', '$created_at', '$hold_end_date', '$created_by', '$remark', '$stage_no', '$act_status', '$type', '$table_name', '$ip_address')";
        $updt_history_sql = mysqli_query($con, $updt_history_query);
        if (!$updt_history_sql) {
            throw new Exception(mysqli_error($con));
        }

        // if ($sql && $updt_history_sql) {
        //     $deleteqry = mysqli_query($con, "DELETE from `prj_vendor_otherdocs` where `unique_id`='$_POST[unique_id]'");
        //     $oth = count($_POST['other_name']);
        //     for ($i = 0; $i < $oth; $i++) {

        //         if ($_POST['other_name'][0] != '') {
        //             $unique_id = $_POST['unique_id'];
        //             $other_name = $_POST['other_name'][$i];
        //             if (isset($_POST['other_attach'][$i]) != '' && $_FILES['other_attach']['name'][$i] == FALSE) //For File update with existing value
        //             {
        //                 $other_attach = $_POST['other_attach'][$i]; // hidden value

        //             } else {
        //                 if ($_FILES['other_attach']['name'][$i] != '') { // for new file insert with previous data exist

        //                     $exn = pathinfo($_FILES['other_attach']['name'][$i], PATHINFO_EXTENSION);

        //                     $other_attach = time() . rand(1000, 9999) . '.' . $exn;

        //                     $ottupl = move_uploaded_file($_FILES["other_attach"]["tmp_name"][$i], '../customer_attach/other_attach/' . $other_attach);
        //                 } else {
        //                     $other_attach = '';
        //                 }
        //             }
        //             $othins = mysqli_query($con, "INSERT INTO `prj_vendor_otherdocs`( `document_name`, `doc_attach`, `unique_id`, `status`) VALUES ('$other_name','$other_attach','$unique_id','1')");
        //         }
        //     }
        // }
        if ($sql && $updt_history_sql) {
            // ---- EDIT code for other attachments Dt:13/08/2025 By Rakesh----
            $uploadDir  = '../customer_attach/other_attach/';
            $unique_id  = mysqli_real_escape_string($con, $_POST['unique_id']);

            // From the form
            $names      = isset($_POST['other_name']) ? $_POST['other_name'] : [];  // text fields
            $ids        = isset($_POST['other_id']) ? $_POST['other_id'] : [];      // hidden IDs
            $oldFiles   = isset($_POST['old_other_attach']) ? $_POST['old_other_attach'] : []; // hidden previous filenames
            $files      = isset($_FILES['other_attach']) ? $_FILES['other_attach'] : ['name' => [], 'tmp_name' => []];

            // 1) Find which existing DB rows to delete (those not posted back)
            $existingIds = [];
            $res = mysqli_query($con, "SELECT id FROM prj_vendor_otherdocs WHERE unique_id='$unique_id'");
            if (!$res) {
                throw new Exception(mysqli_error($con));
            }
            while ($r = mysqli_fetch_assoc($res)) {
                $existingIds[] = (int)$r['id'];
            }

            $keepIds = array_filter(array_map('intval', $ids)); // ids coming back from the form
            $toDelete = array_diff($existingIds, $keepIds);
            if (!empty($toDelete)) {
                $idList = implode(',', $toDelete);
                if (!mysqli_query($con, "DELETE FROM prj_vendor_otherdocs WHERE unique_id='$unique_id' AND id IN ($idList)")) {
                    throw new Exception(mysqli_error($con));
                }
            }

            // 2) Upsert each row sent from the form
            $rows = count($names);
            for ($i = 0; $i < $rows; $i++) {
                $name = trim(isset($names[$i]) ? $names[$i] : '');

                // Skip completely empty rows
                $postedFileName = isset($files['name'][$i]) ? $files['name'][$i] : '';
                $prevFile       = isset($oldFiles[$i]) ? $oldFiles[$i] : '';
                $rowId          = isset($ids[$i]) ? (int)$ids[$i] : 0;

                if ($name === '' && $postedFileName === '' && $prevFile === '') {
                    continue;
                }

                // Decide final file name (keep old unless a new file uploaded)
                $finalFile = $prevFile;
                if ($postedFileName !== '') {
                    $file = array(
                        'name'     => $files['name'][$i],
                        'type'     => $files['type'][$i],
                        'tmp_name' => $files['tmp_name'][$i],
                        'error'    => $files['error'][$i],
                        'size'     => $files['size'][$i]
                    );
                    $uploadResult = uploadCustomerAttachment(
                        $file,
                        $uploadDir,
                        array('jpg', 'jpeg', 'png', 'pdf')
                    );
                    if (!$uploadResult['status']) {
                        throw new Exception('Other Attachment: ' . $uploadResult['error']);
                    }
                    $finalFile = $uploadResult['filename'];
                    // Store uploaded file path for rollback/delete if required
                    $uploadedFiles[] = $uploadDir . $finalFile;

                    if (!empty($prevFile)) {
                        @unlink($uploadDir . $prevFile);
                    }
                }

                // if (!empty($postedFileName)) {
                //     $ext = strtolower(pathinfo($postedFileName, PATHINFO_EXTENSION));
                //     if ($ext !== '') {
                //         $finalFile = time() . rand(1000, 9999) . '.' . $ext;
                //         @move_uploaded_file($files['tmp_name'][$i], $uploadDir . $finalFile);
                //     }
                // }

                $escName = mysqli_real_escape_string($con, $name);
                $escFile = mysqli_real_escape_string($con, $finalFile);

                if ($rowId > 0) {
                    // UPDATE existing
                    if (!mysqli_query($con, "UPDATE prj_vendor_otherdocs SET document_name='$escName', doc_attach='$escFile' WHERE id=$rowId AND unique_id='$unique_id'")) {
                        throw new Exception(mysqli_error($con));
                    }
                } else {
                    // INSERT new
                    if (!mysqli_query($con, "INSERT INTO prj_vendor_otherdocs (document_name, doc_attach, unique_id, status) VALUES ('$escName', '$escFile', '$unique_id', '1')")) {
                        throw new Exception(mysqli_error($con));
                    }
                }
            }
            //end code
        }
        $id = $_GET['id'];
        $url = "master/creditor/mng_crdtr_vendor.php";
        $menuid = getMenuById($con, $url);
        $stage_no = '0';
        $status = '0';
        $project_id = '';
        $subproj_id = '';
        $empid = $_SESSION['ERP_SESS_ID'];
        $deptid = getdeptid($con, $empid);
        $req_no = '';
        $request_amount = '';
        $approval_date = date("Y-m-d H:i:s");
        $qry = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id` = '$empid'");
        $fetch = mysqli_fetch_object($qry);
        $created_by = $fetch->fullname;
        $reciever = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $deptid, $request_amount, $empid);
        $notificationmsg = "Vendor is updated by " . $created_by . " and is pending for Approval in your side. "; //notification msg
        saveNotice($con, $id, "Vendor", $req_no, $url, $request_amount, $notificationmsg, $reciever, $empid, $approval_date);
        //=========Work Flow Notification============

        // =========================
        // Activity
        // =========================
        $module          = "Master Data";
        $sub_module      = "General";
        $sub_sub_module  = "Manage Creditors";
        $sub_sub_module2 = "Update Vendor Details";
        $sts_dtls        = "Updated"; // put action status details
        $module_dtls     = "master/creditor/view_crdtr_vendor.php?id=" . $id;
        $storeActivity   = storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $empid, $sub_sub_module, $sub_sub_module2);

        mysqli_commit($con);
        // ================= COMMIT =================

        echo "<script>alert('Vendor Details updated Successfully.')</script>";
        echo "<script>";
        echo "document.location='mng_crdtr_vendor.php'";
        echo "</script>";
    } catch (Exception $e) {
        mysqli_rollback($con);

        foreach ($uploadedFiles as $uploadedFile) {
            if (file_exists($uploadedFile)) {
                @unlink($uploadedFile);
            }
        }

        echo '<script>
        alert("Error: ' . addslashes($e->getMessage()) . '");
    </script>';
    }
}
// Get prject and subproject 
function getPrjSubprj($con, $empid)
{
    $sql = mysqli_query($con, "SELECT x.org_nm, x.prj_id, x.subprj_id FROM hr_employee_service_register x JOIN mstr_emp y ON x.emp_name = y.id WHERE x.ref_id = 0 AND y.status = '1' AND y.id = '$empid' UNION SELECT x.org_nm, x.prj_id, x.subprj_id FROM hr_employee_service_register x JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id WHERE x.ref_id <> 0 AND y.status = '1' AND y.id = '$empid'");
    if ($sql && mysqli_num_rows($sql) > 0) {
        $row = mysqli_fetch_assoc($sql);
        return [$row['org_nm'], $row['prj_id'], $row['subprj_id']];
    }
}
?>
<?php
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $subtype = $_GET['subtype'];
    $sql_fetch = mysqli_query($con, "SELECT x.*,y.`typenm`,z.`subtypenm`,a.`sname` FROM `prj_vendor` x,`fin_grouping_type` y,`fin_grouping_subtype` z,`prj_state` a WHERE x.`group_type`=y.`id` AND x.`supplyplace`=a.`id` AND x.`group_subtype`= z.`id` AND x.`id`=" . $id);
    $fetch = mysqli_fetch_object($sql_fetch);
}
?>
<link href="<?php echo SITE_URL; ?>/basic/master/creditor/css/mng_creditor.css" rel="stylesheet">
<title><?php if (isset($_GET['id'])) {
            echo "Update Vendor Details";
        } ?> : Suryam Group</title>


<div id="page-wrapper">
    <section class="top-sec">
        <div class="row mt-2">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel tabbed-panel panel-info">
                    <div class="clearfix panel-heading px-2">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12"></div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left">
                            <h4 class="text-center fw-bolder"><?php if (isset($_GET['id'])) {
                                                                    echo "Update Vendor Details";
                                                                } ?></h4>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right mt-1">
                            <div class="list_icon text-right mt-1">
                                <a onClick='<?php if (isset($_GET['id'])) {
                                                echo 'javascript:location.href="mng_crdtr_vendor.php"';
                                            } else {
                                                if (isset($msg)) {
                                                    echo 'javascript:history.go(-2)';
                                                } else {
                                                    echo 'javascript:history.go(-1)';
                                                };
                                            } ?>' href="javascript:history.back(-1)"><i class="fa-solid fa-square-left fa-2xl"></i></a>
                            </div>
                        </div>
                    </div>
                    <?php if (isset($msg)) {
                        echo "<i style=color:#33D15B;>" . $msg . "</i>";
                    } ?>
                    <div class="panel-body p-0">
                        <div class="row">
                            <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                                    <div class="form-row">
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                            <div class="panel panel-default">
                                                <div class="panel-body p-1">
                                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ">
                                                        <form class="form-row">
                                                            <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12">
                                                                <div class="form-group">
                                                                    <label for="cstmrtype">Type </label><br>
                                                                    <select class="form-control " name="group_type" readonly>
                                                                        <?php
                                                                        $plcqr = mysqli_query($con, "SELECT `id`,`typenm`,`status` FROM `fin_grouping_type` WHERE `status`='1' and id='3'");
                                                                        while ($fthplc = mysqli_fetch_object($plcqr)) {
                                                                            $select = '';
                                                                            if ($fetch->group_type == $fthplc->id) {
                                                                                $select = 'selected';
                                                                            }
                                                                            echo "<option value='" . $fthplc->id . "'" . $select . ">" . $fthplc->typenm . "</option>";
                                                                        }
                                                                        ?>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12">
                                                                <div class="form-group">
                                                                    <label for="cstmrtype"> SubType</label><br>
                                                                    <select class="form-control select2" name="group_subtype" id="group_subtype" readonly>

                                                                        <option value="">--- Select ---</option>
                                                                        <?php
                                                                        $plcqr = mysqli_query($con, "SELECT `id`,`undergrp`,`grptypnm`,`status`,`subtypenm` FROM `fin_grouping_subtype` WHERE `undergrp`='Type' and `grptypnm`='3' and  `status`='1'");
                                                                        while ($fthplc = mysqli_fetch_object($plcqr)) {
                                                                            $select = '';
                                                                            if (isset($_GET['id'])) {
                                                                                if ($fetch->group_subtype == $fthplc->id) {
                                                                                    $select = 'selected';
                                                                                }
                                                                            }
                                                                            echo "<option value='" . $fthplc->id . "'" . $select . ">" . $fthplc->subtypenm . "</option>";
                                                                        }
                                                                        ?>
                                                                    </select>
                                                                    <div class="col-md-12" id="errorgroup_subtype" style="display:none;" align="center">
                                                                        <strong style="color:red;font-size: 10px;" id="group_subtypemsg"></strong>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12">
                                                                <div class="form-group">
                                                                    <label for="cstmrtype">Customer Type</label><br>
                                                                    <input type="radio" name="cstmrtype" id="cstmrtype" value="Business" <?php
                                                                                                                                            if (isset($_GET['id'])) {
                                                                                                                                                if ($fetch->cstmrtype == "Business") {
                                                                                                                                                    echo "checked";
                                                                                                                                                }
                                                                                                                                            } else {
                                                                                                                                                echo "checked";
                                                                                                                                            }
                                                                                                                                            ?>> Business &nbsp; &nbsp;
                                                                    <input type="radio" name="cstmrtype" id="cstmrtype" value="Individual" <?php
                                                                                                                                            if (isset($_GET['id'])) {
                                                                                                                                                if ($fetch->cstmrtype == "Individual") {
                                                                                                                                                    echo "checked";
                                                                                                                                                }
                                                                                                                                            }
                                                                                                                                            ?>> Individual
                                                                </div>
                                                            </div>
                                                            <?php
                                                            if (isset($_GET['id'])) { ?>
                                                                <script>
                                                                    $("#group_subtype").css("pointer-events", "none");
                                                                </script>

                                                            <?php } ?>
                                                            <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 ">
                                                                <div class="form-group">
                                                                    <label for="prmcontact">Primary Contact</label><br>
                                                                    <input type="text" class="form-control" name="prmcontact" id="prmcontact" placeholder="Name of The Customer" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                                            echo $fetch->contact_name;
                                                                                                                                                                                        } ?>" autocomplete="off">

                                                                    <div id="errorprmcontact" style="display:none;" align="center">
                                                                        <strong style="color:red;font-size: 10px;" id="prmcontactmsg"></strong>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 ">
                                                                <div class="form-group">
                                                                    <label for="companynm">Company Name</label><br>
                                                                    <input type="text" class="form-control" name="companynm" id="companynm" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                        echo $fetch->vendor_name;
                                                                                                                                                    } ?>" placeholder="Name of The Company" autocomplete="off">
                                                                    <div class="col-md-12" id="errorcompanynm" style="display:none;" align="center">
                                                                        <strong style="color:red;font-size: 10px;" id="companynmmsg"></strong>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 ">
                                                                <div class="form-group">
                                                                    <label for="cusmail">Customer Email</label><br>
                                                                    <input type="email" class="form-control" name="cusmail" id="cusmail" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                    echo $fetch->vendor_mail;
                                                                                                                                                } ?>" placeholder="Mail ID of The Customer" autocomplete="off">
                                                                    <div class="col-md-12" id="errorcusmail" style="display:none;" align="center">
                                                                        <strong style="color:red;font-size: 10px;" id="cusmailmsg"></strong>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 ">
                                                                <div class="form-group">
                                                                    <label for="cusphone">Customer Phone</label><br>
                                                                    <input type="text" class="form-control" name="workph" id="workph" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                    echo $fetch->vendor_contact;
                                                                                                                                                } ?>" placeholder="Work Phone" autocomplete="off">
                                                                    <div class="col-md-12" id="errorworkph" style="display:none;" align="center">
                                                                        <strong style="color:red;font-size: 10px;" id="workphmmsg"></strong>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 ">
                                                                <div class="form-group">
                                                                    <label for="cusphone">Additional Phone</label><br>
                                                                    <input type="text" class="form-control" name="mobileno" id="mobileno" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                        echo $fetch->vendor_altno;
                                                                                                                                                    } ?>" placeholder="Mobile" autocomplete="off">
                                                                    <div class="col-md-12" id="errorworkph" style="display:none;" align="center">
                                                                        <strong style="color:red;font-size: 10px;" id="workphmmsg"></strong>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 ">
                                                                <div class="form-group">
                                                                    <label for="dsgntn">Designation</label><br>
                                                                    <input type="text" class="form-control" name="dsgntn" id="dsgntn" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                    echo $fetch->desgn;
                                                                                                                                                } ?>" placeholder="Mention Designation" autocomplete="off">
                                                                    <div class="col-md-12" id="errordsgntn" style="display:none;" align="center">
                                                                        <strong style="color:red;font-size: 10px;" id="dsgntnmsg"></strong>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 ">
                                                                <div class="form-group">
                                                                    <label for="dprtmnt">Department</label><br>
                                                                    <input type="text" class="form-control" name="dprtmnt" id="dprtmnt" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                    echo $fetch->dprtmnt;
                                                                                                                                                } ?>" placeholder="Department Name" autocomplete="off">
                                                                    <div class="col-md-12" id="errordprtmnt" style="display:none;" align="center">
                                                                        <strong style="color:red;font-size: 10px;" id="dprtmntmsg"></strong>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 ">
                                                                <div class="form-group">
                                                                    <label for="website">Website</label><br>
                                                                    <input type="text" class="form-control" name="website" id="website" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                    echo $fetch->website;
                                                                                                                                                } ?>" placeholder="www.websitename.com" autocomplete="off">
                                                                    <div class="col-md-12" id="errorwebsite" style="display:none;" align="center">
                                                                        <strong style="color:red;font-size: 10px;" id="websitemsg"></strong>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                            <!-- Nav tabs -->
                                            <ul class="nav nav-tabs">
                                                <li class="active"><a href="#othrdtls" data-toggle="tab">Other Details</a></li>
                                                <li><a href="#address" data-toggle="tab" id="addrs">Address</a></li>
                                                <li><a href="#bank" data-toggle="tab">Bank Details</a></li>
                                            </ul>
                                            <!-- Tab panes -->
                                            <div class="tab-content">
                                                <div class="tab-pane fade in active" id="othrdtls">
                                                    <div class="othrcontent" style="margin-top: 10px;">
                                                        <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 ">
                                                            <div class="form-group">
                                                                <label for="gsttreat">GST Treatment</label><br>
                                                                <select class="form-control" name="gsttreat" id="gsttreat">
                                                                    <?php
                                                                    if (isset($_GET['id'])) {
                                                                        echo "<option value='" . $fetch->gsttreat . "'>" . $fetch->gsttreat . "</option>";
                                                                    }
                                                                    ?>
                                                                    <option value="">--- Select ---</option>
                                                                    <option value="Registered Business - Regular">Registered Business - Regular</option>
                                                                    <option value="Registered Business - Composition">Registered Business - Composition</option>
                                                                    <option value="Unregistered Business">Unregistered Business</option>
                                                                    <option value="Consumer">Consumer</option>
                                                                    <option value="Overseas">Overseas</option>
                                                                    <option value="Special Economic Zone">Special Economic Zone</option>
                                                                    <option value="Deemed Export">Deemed Export</option>
                                                                </select>
                                                                <div class="col-md-12" id="errorgsttreat" style="display:none;" align="center">
                                                                    <strong style="color:red;font-size: 10px;" id="gsttreatmsg"></strong>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 ">
                                                            <div class="form-group">
                                                                <label for="supplyplace">Place Of Supply</label><br>
                                                                <select class="form-control select2" name="supplyplace" id="supplyplace">
                                                                    <?php
                                                                    if (isset($_GET['id'])) {
                                                                        $stid = $fetch->supplyplace;
                                                                        $splyqr = mysqli_query($con, "SELECT `id`,`sname` FROM `prj_state` WHERE `id`='$stid'");
                                                                        $fthst = mysqli_fetch_object($splyqr);
                                                                        echo "<option value='" . $fthst->id . "'>" . $fthst->sname . "</option>";
                                                                    }
                                                                    ?>
                                                                    <option value="">--- Select ---</option>
                                                                    <?php
                                                                    $plcqr = mysqli_query($con, "SELECT `id`,`status`,`sname` FROM `prj_state` WHERE `status`='1'");
                                                                    while ($fthplc = mysqli_fetch_object($plcqr)) {
                                                                        echo "<option value='" . $fthplc->id . "'>" . $fthplc->sname . "</option>";
                                                                    }
                                                                    ?>
                                                                </select>
                                                                <div class="col-md-12" id="errorsupplyplace" style="display:none;" align="center">
                                                                    <strong style="color:red;font-size: 10px;" id="supplyplacemsg"></strong>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12">
                                                            <div class="form-group">
                                                                <label for="taxprefer">Tax Preference</label><br>
                                                                <input type="radio" name="taxprefer" id="taxprefer" value="Taxable" <?php
                                                                                                                                    if (isset($_GET['id'])) {
                                                                                                                                        if ($fetch->taxprefer == "Taxable") {
                                                                                                                                            echo "checked";
                                                                                                                                        }
                                                                                                                                    } else {
                                                                                                                                        echo "checked";
                                                                                                                                    }
                                                                                                                                    ?>> Taxable &nbsp; &nbsp;
                                                                <input type="radio" name="taxprefer" id="taxprefer" value="Tax Exempt" <?php
                                                                                                                                        if (isset($_GET['id'])) {
                                                                                                                                            if ($fetch->taxprefer == "Tax Exempt") {
                                                                                                                                                echo "checked";
                                                                                                                                            }
                                                                                                                                        }
                                                                                                                                        ?>> Tax Exempt
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12" id="showReason" <?php
                                                                                                                            if (isset($_GET['id'])) {
                                                                                                                                if ($fetch->taxprefer == "Taxable") {
                                                                                                                                    echo "display: none;";
                                                                                                                                }
                                                                                                                            } else {
                                                                                                                                echo "display: none;";
                                                                                                                            }
                                                                                                                            ?>">
                                                            <div class="form-group">
                                                                <label for="exmrsn">Exemption Reason</label><br>
                                                                <input type="text" class="form-control" name="exmrsn" id="exmrsn" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                echo $fetch->exmrsn;
                                                                                                                                            } ?>" placeholder="Reason for Excluding This Contact From GST" autocomplete="off">
                                                                <div class="col-md-12" id="errorexmrsn" style="display:none;" align="center">
                                                                    <strong style="color:red;font-size: 10px;" id="exmrsnmsg"></strong>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12">
                                                            <div class="form-group">
                                                                <label for="gstin">GSTIN / UIN</label><br>
                                                                <input type="text" class="form-control" name="gstin" id="gstin" value="<?php if (isset($_GET['id'])) {
                                                                                                                                            echo $fetch->tin_no;
                                                                                                                                        } ?>" placeholder="Mention GSTIN/UIN" autocomplete="off">
                                                                <input type="hidden" name="gstinval" id="gstinval" value="">
                                                                <div class="col-md-12" id="errorgstinval" style="display:none;" align="center">
                                                                    <strong style="color:red;font-size: 10px;" id="gstinvalmsg"></strong>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12">
                                                            <label for="gstin_attach">GSTIN Attachment</label><br>
                                                            <input type="file" class="form-control" name="gstin_attach" id="gstin_attach" value="" placeholder="Mention GSTIN/UIN" autocomplete="off" accept=".jpg,.jpeg,.png,.pdf">
                                                            <?php if (isset($_GET['id'])) { ?>
                                                                <br>
                                                                <span><a href="../customer_attach/gst_attach/<?php echo $fetch->gstin_attach;  ?>" target="_blank"><?php echo $fetch->gstin_attach;  ?></a></span>

                                                                <input type="hidden" name="gstin_attach_u" value="<?php if ($fetch->gstin_attach != '') {
                                                                                                                        echo $fetch->gstin_attach;
                                                                                                                    } else {
                                                                                                                        echo ' ';
                                                                                                                    } ?>" class="form-control">
                                                            <?php } ?>
                                                            <br><span style="font-size:12px;" class="text-primary"> (Only jpg, jpeg, png & pdf allowed.
    File size must be less than 3 MB.)</span>
                                                            <div class="col-md-12" id="errorgstinattach" style="display:none;" align="center">
                                                                <strong style="color:red;font-size: 10px;" id="gstinmsg"></strong>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12">
                                                        <div class="form-group">
                                                            <label for="pan_or_tan_prefer">PAN/TAN Preference</label><br>
                                                            <input type="hidden" id="getradiopantanval" value="0">
                                                            <input type="radio" name="pan_or_tan_prefer" id="pan_or_tan_prefer" value="Pan" <?php if (isset($_GET['id'])) {
                                                                                                                                                if ($fetch->pan_or_tan_prefer == "0") {
                                                                                                                                                    echo "checked";
                                                                                                                                                }
                                                                                                                                            } else {
                                                                                                                                                echo "checked";
                                                                                                                                            } ?>> Pan &nbsp; &nbsp;
                                                            <input type="radio" name="pan_or_tan_prefer" id="pan_or_tan_prefer" value="Tan" <?php if (isset($_GET['id'])) {
                                                                                                                                                if ($fetch->pan_or_tan_prefer == "1") {
                                                                                                                                                    echo "checked";
                                                                                                                                                }
                                                                                                                                            } else {
                                                                                                                                                echo "checked";
                                                                                                                                            } ?>> Tan
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12" id="showpan" style="display: none;">
                                                        <div class="form-group">
                                                            <label for="pan">PAN</label><br>
                                                            <input type="text" class="form-control" name="pan" id="pan" value="<?php if (isset($_GET['id'])) {
                                                                                                                                    echo $fetch->vendor_pan;
                                                                                                                                } ?>" placeholder="Provide PAN" autocomplete="off">
                                                            <input type="hidden" name="gstinval" id="gstinval" value="">
                                                            <div class="col-md-12" id="errorpan" style="display:none;" align="center">
                                                                <strong style="color:red;font-size: 10px;" id="panmsg"></strong>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12" id="showtan" style="display: none;">
                                                        <div class="form-group">
                                                            <label for="gstin">TAN</label><br>
                                                            <input type="text" class="form-control" name="tan" id="tan" value="<?php if (isset($_GET['id'])) {
                                                                                                                                    echo $fetch->vendor_tan;
                                                                                                                                } ?>" placeholder="Provide TAN" autocomplete="off">
                                                            <input type="hidden" name="tanval" id="tanval" value="">
                                                            <div class="col-md-12" id="errortan" style="display:none;" align="center">
                                                                <strong style="color:red;font-size: 10px;" id="tanmsg"></strong>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12">
                                                        <div class="form-group">
                                                            <label for="pan_attach">Pan/Tan Attachment</label><br>
                                                            <input type="file" class="form-control" name="pan_attach" id="pan_attach" value="" placeholder="Mention GSTIN/UIN" autocomplete="off" accept=".jpg,.jpeg,.png,.pdf">
                                                            <?php if (isset($_GET['id'])) { ?>
                                                                <br>
                                                                <span><a href="../customer_attach/pan_attach/<?php echo $fetch->pan_attach;  ?>" target="_blank"><?php echo $fetch->pan_attach;  ?></a></span>
                                                                <input type="hidden" name="pan_attach_u" value="<?php if ($fetch->pan_attach != '') {
                                                                                                                    echo $fetch->pan_attach;
                                                                                                                } else {
                                                                                                                    echo ' ';
                                                                                                                } ?>" class="form-control">
                                                            <?php } ?>
                                                            <br><span style="font-size:12px;" class="text-primary"> Only jpg, jpeg, png & pdf allowed.File size must be less than 3 MB.</span>
                                                            <div class="col-md-12" id="errorpan_attach" style="display:none;" align="center">
                                                                <strong style="color:red;font-size: 10px;" id="pan_tan_attachmsg"></strong>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <?php if (isset($_GET['id'])) { ?>
                                                        <input type="hidden" name="unique_id" value="<?php echo $fetch->unique_id; ?>">
                                                        <div class="input_fields_wrap">
                                                            <?php
                                                            $attachother = mysqli_query($con, "SELECT * FROM `prj_vendor_otherdocs` WHERE `status`='1' AND unique_id='" . $fetch->unique_id . "'");
                                                            $coun = mysqli_num_rows($attachother);

                                                            if ($coun > 0) {
                                                                $k = 1;
                                                                while ($fthother = mysqli_fetch_object($attachother)) { ?>
                                                                    <div class="col-lg-12" id="append">
                                                                        <div class="row" id="rmvbm<?php echo $k; ?>">

                                                                            <!-- Hidden inputs for backend reference -->
                                                                            <input type="hidden" name="other_id[]" value="<?php echo (int)$fthother->id; ?>">
                                                                            <input type="hidden" name="old_other_attach[]" value="<?php echo htmlspecialchars($fthother->doc_attach); ?>">

                                                                            <!-- Document name -->
                                                                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                                                                <div class="form-group">
                                                                                    <label for="other_name">Other Name</label><br>
                                                                                    <input type="text" class="form-control" name="other_name[]" value="<?php echo htmlspecialchars($fthother->document_name); ?>" placeholder="Enter Attachment Name" autocomplete="off">
                                                                                </div>
                                                                            </div>

                                                                            <!-- File upload -->
                                                                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                                                                <div class="form-group">
                                                                                    <label for="other_attach">Other Attachment</label><br>
                                                                                    <input type="file" class="form-control" name="other_attach[]" placeholder="Upload File" autocomplete="off" accept=".jpg,.jpeg,.png,.pdf">
                                                                                    <?php if (!empty($fthother->doc_attach)) { ?>
                                                                                        <span>
                                                                                            <a href="../customer_attach/other_attach/<?php echo htmlspecialchars($fthother->doc_attach); ?>" target="_blank">
                                                                                                <?php echo htmlspecialchars($fthother->doc_attach); ?>
                                                                                            </a>
                                                                                        </span>
                                                                                    <?php } ?>
                                                                                    <br><span style="font-size:12px;" class="text-primary"> Only jpg, jpeg, png & pdf allowed.File size must be less than 3 MB.</span>
                                                                                </div>
                                                                            </div>

                                                                            <?php if ($k > 1) { ?>
                                                                                <button type="button" class="btn btn-danger btn-xs remove_field" onclick="rmve(<?php echo $k; ?>)" style="margin-top:3px;">X</button>
                                                                            <?php } ?>
                                                                        </div>
                                                                    </div>
                                                                <?php $k++;
                                                                }
                                                            } else { ?>
                                                                <!-- If no attachments exist -->
                                                                <div class="col-lg-12" id="append3">
                                                                    <input type="hidden" name="other_id[]" value="">
                                                                    <input type="hidden" name="old_other_attach[]" value="">
                                                                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                                                        <div class="form-group">
                                                                            <label for="other_name">Other Name</label>
                                                                            <input type="text" class="form-control" name="other_name[]" placeholder="Enter Name" autocomplete="off">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                                                        <div class="form-group">
                                                                            <label for="other_attach">Other Attachment</label>
                                                                            <input type="file" class="form-control" name="other_attach[]" placeholder="Upload File" autocomplete="off" accept=".jpg,.jpeg,.png,.pdf">
                                                                            <br><span style="font-size:12px;" class="text-primary"> Only jpg, jpeg, png & pdf allowed.File size must be less than 3 MB.</span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            <?php } ?>
                                                        </div>

                                                    <?php } else { ?>
                                                        <!-- ADD case -->
                                                        <div class="clearfix"></div>
                                                        <div class="input_fields_wrap">
                                                            <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12">
                                                                <div class="form-group">
                                                                    <label for="other_name">Other</label><br>
                                                                    <input type="text" class="form-control" name="other_name[]" placeholder="Enter Attachment Name" autocomplete="off">
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12">
                                                                <div class="form-group">
                                                                    <label for="other_attach">Other Attachment</label><br>
                                                                    <input type="file" class="form-control" name="other_attach[]" placeholder="Upload File" autocomplete="off" accept=".jpg,.jpeg,.png,.pdf">
                                                                    <br><span style="font-size:12px;" class="text-primary"> Only jpg, jpeg, png & pdf allowed.File size must be less than 3 MB.</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    <?php } ?>
                                                    <!-- Add button -->
                                                    <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12">
                                                        <div class="form-group">
                                                            <label for="other">&nbsp;</label>
                                                            <button type="button" class="btn btn-primary btn-xs add_field_button" style="margin-top: 20px;">
                                                                <i class="fa fa-plus fa-fw"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="tab-pane fade" id="address">
                                                    <div class="adrs" style="margin-top: 10px;">
                                                        <div class="row">
                                                            <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
                                                                <h5><strong style="text-decoration: underline;">BILLING ADDRESS</strong></h5>
                                                                <div class="row">
                                                                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                                                        <label for="bilattn">Attention</label>
                                                                    </div>
                                                                    <div class="col-lg-8 form-group">
                                                                        <input class="form-control" type="text" name="bilattn" id="bilattn" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                        echo $fetch->bilattn;
                                                                                                                                                    } ?>" placeholder="Billing Attention" autocomplete="off">
                                                                        <div class="col-md-12" id="errorbilattn" style="display:none;" align="center">
                                                                            <strong style="color:red;font-size: 10px;" id="bilattnmsg"></strong>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                                                        <label for="bilcntry">Country</label>
                                                                    </div>
                                                                    <div class="col-lg-8 form-group">
                                                                        <select class="form-control select2" name="bilcntry" id="bilcntry">
                                                                            <?php
                                                                            if (isset($_GET['id'])) {
                                                                                echo "<option value='" . $fetch->bilcntry . "'>" . $fetch->bilcntry . "</option>";
                                                                            }
                                                                            ?>
                                                                            <option value="">Select</option>
                                                                            <option value="India">India</option>
                                                                            <option value="Myanmar (Burma)">Myanmar (Burma)</option>
                                                                            <option value="Sri Lanka">Sri Lanka</option>
                                                                            <option value="Bangladesh">Bangladesh</option>
                                                                            <option value="Thailand">Thailand</option>
                                                                            <option value="China">China</option>
                                                                            <option value="UK">UK</option>
                                                                            <option value="Singapore">Singapore</option>
                                                                            <option value="South korea">South korea</option>
                                                                            <option value="North Korea">North Korea</option>
                                                                            <option value="Netherlands">Netherlands</option>
                                                                        </select>
                                                                        <div class="col-md-12" id="errorbilcntry" style="display:none;" align="center">
                                                                            <strong style="color:red;font-size: 10px;" id="bilcntrynmsg"></strong>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                                                        <label for="biladd">Address</label>
                                                                    </div>
                                                                    <div class="col-lg-8 form-group">
                                                                        <textarea class="form-control" name="biladd" id="biladd" rows="3" placeholder="Billing Address Details" autocomplete="off" style="resize: none;"><?php if (isset($_GET['id'])) {
                                                                                                                                                                                                                                echo $fetch->vendor_address;
                                                                                                                                                                                                                            } ?></textarea>
                                                                        <div class="col-md-12" id="errorbiladd" style="display:none;" align="center">
                                                                            <strong style="color:red;font-size: 10px;" id="biladdmsg"></strong>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                                                        <label for="bilcity">City</label>
                                                                    </div>
                                                                    <div class="col-lg-8 form-group">
                                                                        <input class="form-control" type="text" name="bilcity" id="bilcity" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                        echo $fetch->bilcity;
                                                                                                                                                    } ?>" placeholder="Name of The City" autocomplete="off">
                                                                        <div class="col-md-12" id="errorbilcity" style="display:none;" align="center">
                                                                            <strong style="color:red;font-size: 10px;" id="bilcitymsg"></strong>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                                                        <label for="bilstate">State</label>
                                                                    </div>
                                                                    <div class="col-lg-8 form-group">
                                                                        <select class="form-control select2" name="bilstate" id="bilstate">
                                                                            <?php
                                                                            if (isset($_GET['id'])) {
                                                                                $blstid = $fetch->bilstate;
                                                                                $sqr = mysqli_query($con, "SELECT `id`,`sname` FROM `prj_state` WHERE `id`='$blstid'");
                                                                                $fst = mysqli_fetch_object($sqr);
                                                                                echo "<option value='" . $fst->id . "'>" . $fst->sname . "</option>";
                                                                            } ?>
                                                                            <option value="">--Select--</option>
                                                                            <?php
                                                                            $sqr = mysqli_query($con, "SELECT `id`,`sname`,`status` FROM `prj_state` WHERE `status`='1'");
                                                                            while ($fthst = mysqli_fetch_object($sqr)) {
                                                                                echo "<option value='" . $fthst->id . "'>" . $fthst->sname . "</option>";
                                                                            }
                                                                            ?>
                                                                        </select>
                                                                        <div class="col-md-12" id="errorbilstate" style="display:none;" align="center">
                                                                            <strong style="color:red;font-size: 10px;" id="bilstatemsg"></strong>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                                                        <label for="bilzip">Zip Code</label>
                                                                    </div>
                                                                    <div class="col-lg-8 form-group">
                                                                        <input type="text" class="form-control" name="bilzip" id="bilzip" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                        echo $fetch->pin;
                                                                                                                                                    } ?>" placeholder="Enter ZIP" autocomplete="off">
                                                                        <div class="col-md-12" id="errorbilzip" style="display:none;" align="center">
                                                                            <strong style="color:red;font-size: 10px;" id="bilzipmsg"></strong>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                                                        <label for="bilphone">Phone</label>
                                                                    </div>
                                                                    <div class="col-lg-8 form-group">
                                                                        <input type="text" class="form-control" name="bilphone" id="bilphone" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                            echo $fetch->bilphone;
                                                                                                                                                        } ?>" placeholder="Provide Phone Number" autocomplete="off">
                                                                        <div class="col-md-12" id="errorbilphone" style="display:none;" align="center">
                                                                            <strong style="color:red;font-size: 10px;" id="bilphonemsg"></strong>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                                                        <label for="bilfax">Fax</label>
                                                                    </div>
                                                                    <div class="col-lg-8 form-group">
                                                                        <input type="text" class="form-control" name="bilfax" id="bilfax" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                        echo $fetch->bilfax;
                                                                                                                                                    } ?>" placeholder="Fax Number If Any" autocomplete="off">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
                                                                <div class="row">
                                                                    <div class="col-lg-6">
                                                                        <h5><strong style="text-decoration: underline;">SHIPPING ADDRESS</strong></h5>
                                                                    </div>
                                                                    <div class="col-lg-6">
                                                                        <input type="button" class="btn btn-info" name="copybildtls" id="copybildtls" value="▼ Copy Billing Address" onClick="getShipDtls();">
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                                                        <label for="shpattn">Attention</label>
                                                                    </div>
                                                                    <div class="col-lg-8 form-group">
                                                                        <input class="form-control" type="text" name="shpattn" id="shpattn" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                        echo $fetch->shpattn;
                                                                                                                                                    } ?>" placeholder="Shipping Attention" autocomplete="off">
                                                                        <div class="col-md-12" id="errorshpattn" style="display:none;" align="center">
                                                                            <strong style="color:red;font-size: 10px;" id="shpattnmsg"></strong>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                                                        <label for="shpcntry">Country</label>
                                                                    </div>
                                                                    <div class="col-lg-8 form-group">
                                                                        <select class="form-control select2" name="shpcntry" id="shpcntry">
                                                                            <?php
                                                                            if (isset($_GET['id'])) {
                                                                                echo "<option value='" . $fetch->shpcntry . "'>" . $fetch->shpcntry . "</option>";
                                                                            }
                                                                            ?>
                                                                            <option value="">--Select--</option>
                                                                            <option value="India">India</option>
                                                                            <option value="Myanmar (Burma)">Myanmar (Burma)</option>
                                                                            <option value="Sri Lanka">Sri Lanka</option>
                                                                            <option value="Bangladesh">Bangladesh</option>
                                                                            <option value="Thailand">Thailand</option>
                                                                            <option value="China">China</option>
                                                                            <option value="UK">UK</option>
                                                                        </select>
                                                                        <div class="col-md-12" id="errorshpcntry" style="display:none;" align="center">
                                                                            <strong style="color:red;font-size: 10px;" id="shpcntrymsg"></strong>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                                                        <label for="shpadd">Address</label>
                                                                    </div>
                                                                    <div class="col-lg-8 form-group">
                                                                        <textarea class="form-control" name="shpadd" id="shpadd" rows="3" placeholder="Shipping Address Details" autocomplete="off" style="resize: none;"><?php if (isset($_GET['id'])) {
                                                                                                                                                                                                                                echo $fetch->shpadd;
                                                                                                                                                                                                                            } ?></textarea>
                                                                        <div class="col-md-12" id="errorshpadd" style="display:none;" align="center">
                                                                            <strong style="color:red;font-size: 10px;" id="shpaddmsg"></strong>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                                                        <label for="shpcity">City</label>
                                                                    </div>
                                                                    <div class="col-lg-8 form-group">
                                                                        <input class="form-control" type="text" name="shpcity" id="shpcity" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                        echo $fetch->shpcity;
                                                                                                                                                    } ?>" placeholder="Name of The City" autocomplete="off">
                                                                        <div class="col-md-12" id="errorshpcity" style="display:none;" align="center">
                                                                            <strong style="color:red;font-size: 10px;" id="shpcitymsg"></strong>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                                                        <label for="shpstate">State</label>
                                                                    </div>
                                                                    <div class="col-lg-8 form-group">
                                                                        <select class="form-control select2" name="shpstate" id="shpstate">
                                                                            <?php
                                                                            if (isset($_GET['id'])) {
                                                                                $sid = $fetch->shpstate;
                                                                                $stateqr = mysqli_query($con, "SELECT `id`,`sname` FROM `prj_state` WHERE `id`='$sid'");
                                                                                $fhst = mysqli_fetch_object($stateqr);

                                                                                echo "<option value='" . $fhst->id . "'>" . $fhst->sname . "</option>";
                                                                            } ?>
                                                                            <option value="">Select</option>
                                                                            <?php
                                                                            $sqr = mysqli_query($con, "SELECT `id`,`sname`,`status` FROM `prj_state` WHERE `status`='1'");
                                                                            while ($fthst = mysqli_fetch_object($sqr)) {
                                                                                echo "<option value='" . $fthst->id . "'>" . $fthst->sname . "</option>";
                                                                            }
                                                                            ?>
                                                                        </select>
                                                                        <div class="col-md-12" id="errorshpstate" style="display:none;" align="center">
                                                                            <strong style="color:red;font-size: 10px;" id="shpstatemsg"></strong>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                                                        <label for="shpzip">Zip Code</label>
                                                                    </div>
                                                                    <div class="col-lg-8 form-group">
                                                                        <input type="text" class="form-control" name="shpzip" id="shpzip" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                        echo $fetch->shpzip;
                                                                                                                                                    } ?>" placeholder="Enter ZIP" autocomplete="off">
                                                                        <div class="col-md-12" id="errorshpzip" style="display:none;" align="center">
                                                                            <strong style="color:red;font-size: 10px;" id="shpzipmsg"></strong>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                                                        <label for="shpphone">Phone</label>
                                                                    </div>
                                                                    <div class="col-lg-8 form-group">
                                                                        <input type="text" class="form-control" name="shpphone" id="shpphone" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                            echo $fetch->shpphone;
                                                                                                                                                        } ?>" placeholder="Provide Phone Number" autocomplete="off">
                                                                        <div class="col-md-12" id="errorshpphone" style="display:none;" align="center">
                                                                            <strong style="color:red;font-size: 10px;" id="shpphonemsg"></strong>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                                                        <label for="shpfax">Fax</label>
                                                                    </div>
                                                                    <div class="col-lg-8 form-group">
                                                                        <input type="text" class="form-control" name="shpfax" id="shpfax" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                        echo $fetch->shpfax;
                                                                                                                                                    } ?>" placeholder="Fax Number If Any" autocomplete="off">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- Bank Details  Santosh-->
                                                <?php
                                                $bank_sql = mysqli_query($con, "SELECT * FROM `creditor_bank_details` WHERE `parent_id` = '$id' and `subtype` = '$fetch->group_subtype'");
                                                $row = mysqli_fetch_assoc($bank_sql);
                                                //if ($row = mysqli_fetch_assoc($bank_sql)) {
                                                // echo $row['bnkdtls_attch'];
                                                ?>
                                                <div class="tab-pane fade in" id="bank">
                                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                                        <div class="form-group">
                                                            <label for="accunt_type">Account Type</label>
                                                            <div id="accunt_typediv">
                                                                <select class="form-control" name="accunt_type" id="accunt_type">
                                                                    <option value="">-- Select Account Type --</option>
                                                                    <option value="Domestic" <?php if ($row['accunt_type'] == "Domestic") {
                                                                                                    echo "selected";
                                                                                                } else {
                                                                                                    echo "";
                                                                                                } ?>>
                                                                        Domestic</option>
                                                                    <option value="International" <?php if ($row['accunt_type'] == "International") {
                                                                                                        echo "selected";
                                                                                                    } else {
                                                                                                        echo "";
                                                                                                    } ?>>
                                                                        International</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-12" id="erroraccunt_type" style="display:none;" align="center">
                                                                <strong style="color:red;font-size: 12px;" id="accunt_typemsg"></strong>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                                        <div class="form-group imgDiv">
                                                            <label for="bnkdtls_attch">Bank Details</label>
                                                            <input type="file" name="bnkdtls_attch" id="bnkdtls_attch" class="form-control attmt" autocomplete="off" accept=".jpg, .jpeg, .png" value="">
                                                            <input type="hidden" name="old_bnkdtls_attch" id="old_bnkdtls_attch" value="<?php echo htmlspecialchars($row['bnkdtls_attch']); ?>" class="form-control">
                                                            <span><a href="../customer_attach/bank_attach/<?php echo  $row['bnkdtls_attch'];  ?>" target="_blank"><?php echo  $row['bnkdtls_attch'];  ?></a></span>
                                                            <label style="font-size:12px;" class="text-primary">(Upload
                                                                passbook and cheque
                                                                book front page )Only JPG,JPEG,PNG Image
                                                                allowed.File size must be less than 3 MB.</label>
                                                            <div class="col-md-12" id="errorbnkdtls_attch" style="display:none;" align="center">
                                                                <strong style="color:red;font-size: 12px;" id="bnkdtls_attchmsg"></strong>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                                        <div class="form-group imgDiv">
                                                            <label for="bhimscrnshot_attch">Bhim Screenshot</label>

                                                            <input type="file" name="bhimscrnshot_attch" id="bhimscrnshot_attch" class="form-control attmt" autocomplete="off" accept=".jpg, .jpeg, .png">
                                                            <input type="hidden" name="old_bhimscrnshot_attch" id="old_bhimscrnshot_attch" value="<?php echo htmlspecialchars($row['bhimscrnshot_attch']); ?>">
                                                            <span>
                                                                <a href="../customer_attach/bank_attach/<?php echo htmlspecialchars($row['bhimscrnshot_attch']); ?>" target="_blank"><?php echo htmlspecialchars($row['bhimscrnshot_attch']); ?></a>
                                                            </span>
                                                            <label style="font-size:10px; display: block;" class="text-primary">
                                                                Only JPG, JPEG, PNG images allowed.File size must be less than 3 MB.
                                                            </label>
                                                            <div class="col-md-12" id="errorbhimscrnshot_attch" style="display:none;" align="center">
                                                                <strong style="color:red; font-size: 12px;" id="bhimscrnshot_attchmsg"></strong>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!-- Domestic Bank Details -->

                                                    <div id="domesticdtls" class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="display:<?php echo ($row['accunt_type'] == 'Domestic') ? 'block' : 'none'; ?>">
                                                        <div class="form-row">
                                                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                                                <div class="form-group">
                                                                    <label for="domtic_account_no">Account
                                                                        Number</label>
                                                                    <input type="password" style="display:none">
                                                                    <input type="password" class="form-control numbr" name="domtic_account_no" id="domtic_account_no" placeholder="Enter Account Number" autocomplete="off" onCopy="return false" onDrag="return false" onDrop="return false" onPaste="return false" value="<?php if ($row['accunt_type'] == "Domestic") echo $row['account_no']; ?>">
                                                                </div>
                                                                <div class="col-md-12" id="errordomtic_account_no" style="display:none;" align="center">
                                                                    <strong style="color:red;font-size: 12px;" id="domtic_account_nomsg"></strong>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                                                <div class="form-group">
                                                                    <label for="reenter_account_no">Re enter Account
                                                                        Number</label>
                                                                    <input type="text" class="form-control numbr" name="reenter_account_no" id="reenter_account_no" placeholder="ReEnter Account Number" autocomplete="off" onCopy="return false" onDrag="return false" onDrop="return false" onPaste="return false" value="<?php if ($row['accunt_type'] == "Domestic")  echo $row['account_no']; ?>">
                                                                </div>
                                                                <div class="col-md-12" id="errorreenter_account_no" style="display:none;" align="center">
                                                                    <strong style="color:red;font-size: 12px;" id="reenter_account_nomsg"></strong>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                                                <div class="form-group">
                                                                    <label for="domtic_banknm">Bank Name</label>
                                                                    <input type="text" class="form-control alphbt" name="domtic_banknm" id="domtic_banknm" placeholder="Enter Bank Name" onkeydown="return /[a-z ]/i.test(event.key)" autocomplete="off" value="<?php if ($row['accunt_type'] == "Domestic") echo $row['banknm']; ?>">
                                                                </div>
                                                                <div class="col-md-12" id="errordomtic_banknm" style="display:none;" align="center">
                                                                    <strong style="color:red;font-size: 12px;" id="domtic_banknmmsg"></strong>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                                                <div class="form-group">
                                                                    <label for="domtic_branchnam">Branch Name</label>
                                                                    <input type="text" class="form-control" name="domtic_branchnam" id="domtic_branchnam" placeholder="Enter Branch Name" autocomplete="off" value="<?php if ($row['accunt_type'] == "Domestic") echo $row['branchnam']; ?>">
                                                                </div>
                                                                <div class="col-lg-12 col-md-12 col-sm-12" id="errordomtic_branchnam" style="display:none;" align="center">
                                                                    <strong style="color:red;font-size: 12px;" id="domtic_branchnammsg"></strong>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="ifscdtls">
                                                                <div class="form-group">
                                                                    <label for="domtic_ifsc">IFSC Code</label>
                                                                    <input type="text" class="form-control" name="domtic_ifsc" id="domtic_ifsc" placeholder="Enter IFSC Code" maxlength="11" autocomplete="off" value="<?php if ($row['accunt_type'] == "Domestic") echo $row['domtic_ifsc']; ?>">
                                                                </div>
                                                                <div class="col-md-12" id="errordomtic_ifsc" style="display:none;" align="center">
                                                                    <strong style="color:red;font-size: 12px;" id="domtic_ifscmsg"></strong>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!--  -->
                                                    <!--  -->

                                                    <div id="internationaldtls" class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="display:<?php echo ($row['accunt_type'] == 'International') ? 'block' : 'none'; ?>">
                                                        <div class="form-row">
                                                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                                                <div class="form-group">
                                                                    <label for="intrntnal_account_no">Account
                                                                        Number</label>
                                                                    <input type="password" class="form-control numbr" name="intrntnal_account_no" id="intrntnal_account_no" placeholder="Enter Account Number" autocomplete="off" onCopy="return false" onDrag="return false" onDrop="return false" onPaste="return false" value="<?php if ($row['accunt_type'] == "International") echo $row['account_no']; ?>">
                                                                </div>
                                                                <div class="col-lg-12" id="errorintrntnal_account_no" style="display:none;" align="center">
                                                                    <strong style="color:red;font-size: 12px;" id="intrntnal_account_nomsg"></strong>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                                                <div class="form-group">
                                                                    <label for="reenter_intrnal_account_no">Re enter
                                                                        Account Number</label>
                                                                    <input type="text" class="form-control numbr" name="reenter_intrnal_account_no" id="reenter_intrnal_account_no" placeholder="ReEnter Account Number" autocomplete="off" onCopy="return false" onDrag="return false" onDrop="return false" onPaste="return false" value="<?php if ($row['accunt_type'] == "International") echo $row['account_no']; ?>">
                                                                </div>
                                                                <div class="col-md-12" id="errorreenter_intrnal_account_no" style="display:none;" align="center">
                                                                    <strong style="color:red;font-size: 12px;" id="reenter_intrnal_account_nomsg"></strong>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                                                <div class="form-group">
                                                                    <label for="intrntnal_banknm">Bank Name</label>
                                                                    <input type="text" class="form-control alphbt" name="intrntnal_banknm" id="intrntnal_banknm" placeholder="Enter Bank Name" onkeydown="return /[a-z ]/i.test(event.key)" autocomplete="off" value="<?php if ($row['accunt_type'] == "International") echo $row['banknm']; ?>">
                                                                </div>
                                                                <div class="col-md-12" id="errorintrntnal_banknm" style="display:none;" align="center">
                                                                    <strong style="color:red;font-size: 12px;" id="intrntnal_banknmmsg"></strong>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                                                <div class="form-group">
                                                                    <label for="intrntnal_branchnam">Branch Name</label>
                                                                    <input type="text" class="form-control" name="intrntnal_branchnam" id="intrntnal_branchnam" placeholder="Enter Branch Name" autocomplete="off" value="<?php if ($row['accunt_type'] == "International") echo $row['branchnam']; ?>">
                                                                </div>
                                                                <div class="col-md-12" id="errorintrntnal_branchnam" style="display:none;" align="center">
                                                                    <strong style="color:red;font-size: 12px;" id="intrntnal_branchnammsg"></strong>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="swift_codedtls">
                                                                <div class="form-group">
                                                                    <label for="swift_code">SWIFT Code</label>
                                                                    <input type="text" class="form-control" name="swift_code" id="swift_code" placeholder="Enter SWIFT Code" maxlength="11" autocomplete="off" value="<?php if ($row['accunt_type'] == "International") echo $row['swift_code']; ?>">
                                                                </div>
                                                                <div class="col-md-12" id="errorswift_code" style="display:none;" align="center">
                                                                    <strong style="color:red;font-size: 12px;" id="swift_codemsg"></strong>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                        <div class="form-group">
                                                            <label for="reqmsg">Message/Remarks</label>
                                                            <textarea class="form-control" name="reqmsg" id="reqmsg" rows="3" placeholder="Any Remarks or Message" autocomplete="off" style="resize: none;"><?php echo $row['reqmsg']; ?>"</textarea>
                                                            <div class="col-md-12" id="errorreqmsg" style="display:none;" align="center">
                                                                <strong style="color:red;font-size: 12px;" id="reqmsgmsg"></strong>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?php //} 
                                                ?>
                                            </div>
                                        </div>
                                        <!-- /.col-lg-6 -->
                                        <div class="col-lg-12 mb-2">
                                            <div class="form-group">
                                                <input type="submit" name="<?php if (isset($_GET['id'])) {
                                                                                echo "upcstmrsbmt";
                                                                            } ?>" id="upcstmrsbmt" value="<?php if (isset($_GET['id'])) {
                                                                                                                echo "UPDATE";
                                                                                                            } ?>" class="btn btn-success mr-2" style="margin-top: 15px; float: right;">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<!-- /#wrapper -->
<?php require_once('../../new_footer.php'); ?>
<script src="<?php echo SITE_URL; ?>/basic/master/creditor/js/common_file_validation.js"></script>

<script>
    $(document).ready(function() {
        $("#accunt_type").change(function() {
            var accunt_type = $(this).val();

            $("#domesticdtls, #internationaldtls").hide();

            if (accunt_type === "Domestic") {
                $("#domesticdtls").show();
            } else if (accunt_type === "International") {
                $("#internationaldtls").show();
            }
        });
    });
    $(document).ready(function() {
        var acunt_num = false;

        $("#intrntnal_account_no,#domtic_account_no").keyup(function() {
            var account_numbr = $(this).val().trim();
            var group_subtype = $("#group_subtype").val();
            if (account_numbr != '') {
                $.ajax({
                    url: 'get_account_no.php',
                    type: 'POST',
                    data: {
                        action: "check_accuntno",
                        account_numbr: account_numbr,
                        group_subtype: group_subtype
                    },
                    success: function(response) {
                        if (response == 1) {
                            acunt_num = false;
                            $("#domtic_account_nomsg,#intrntnal_account_nomsg").html(
                                "! Sorry.. Account Number Not Available");

                            $("#errordomtic_account_no,#errorintrntnal_account_no").show()
                                .delay(6000).fadeOut();
                            $('#upcstmrsbmt').prop('disabled', true);
                        } else if (response == 0) {
                            acunt_num = true;
                            $('#upcstmrsbmt').prop('disabled', false);
                            $("#errordomtic_account_no,#errorintrntnal_account_no").hide();

                        }

                    }

                });

            } else {

                $("#intrntnal_account_no,#domtic_account_no").val('');

            }

        });
    });
    // Form Validation
    $(document).ready(function() {
        $("input[type='text']").on("input", function() {
            $(this).css("border-color", "");
        });

        $("input[type='email']").on("input", function() {
            $(this).css("border-color", "");
        });

        $("input[type='file']").on("input", function() {
            $(this).css("border-color", "");
        });
        $("#upcstmrsbmt").click(function() {
            $("input[type='text']").css("border-color", "");
            var group_subtype = $("#group_subtype").val();
            var prmcontact = $("#prmcontact").val();
            var companynm = $("#companynm").val();
            var cusmail = $("#cusmail").val();
            var re = /^(([^<>()[\]\\.,;:\s@\"]+(\.[^<>()[\]\\.,;:\s@\"]+)*)|(\".+\"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
            var workph = $("#workph").val();
            var dsgntn = $("#dsgntn").val();
            var dprtmnt = $("#dprtmnt").val();
            //var website = $("#website").val();
            var gsttreat = $("#gsttreat").val();
            var gstin = $("#gstin").val();
            //var gstinval = $("#gstinval").val();
            var pan = $("#pan").val();
            var regex = /([A-Z]){5}([0-9]){4}([A-Z]){1}$/;
            var tan = $("#tan").val();
            var regex_tan = /^[A-Z]{4}\d{5}[A-Z]{1}$/;
            var skipPanTan = (gsttreat.toLowerCase() === "overseas"); // Skip PAN/TAN validation if GST Treatment is Overseas
            var supplyplace = $("#supplyplace").val();
            var exmrsn = $("#exmrsn").val();
            var bilattn = $("#bilattn").val();
            var bilcntry = $("#bilcntry").val();
            var biladd = $("#biladd").val();
            var bilcity = $("#bilcity").val();
            var bilstate = $("#bilstate").val();
            var bilzip = $("#bilzip").val();
            var isValidZip = /^[1-9]{1}[0-9]{2}\s{0,1}[0-9]{3}$/gm;
            var isVldUK = /[A-Z]{1,2}[0-9][0-9A-Z]?\s?[0-9][A-Z]{2}/gi;
            var isValidZipshpzp = /^[1-9]{1}[0-9]{2}\s{0,1}[0-9]{3}$/gm;
            var isVldUKshpzp = /[A-Z]{1,2}[0-9][0-9A-Z]?\s?[0-9][A-Z]{2}/gi;
            var bilphone = $("#bilphone").val();
            var shpattn = $("#shpattn").val();
            var shpcntry = $("#shpcntry").val();
            var shpadd = $("#shpadd").val();
            var shpcity = $("#shpcity").val();
            var shpstate = $("#shpstate").val();
            var shpzip = $("#shpzip").val();
            var shpphone = $("#shpphone").val();
            var getradioval = $("#getradioval").val();
            var getradiopantanval = $("#getradiopantanval").val();
            var exmrsnval = $("#exmrsn").val();
            var gstin_val = $("#gstin").val();
            var pan_val = $("#pan").val();
            var tan_val = $("#tan").val();
            var gstin_attach = $("#gstin_attach").val();
            var pan_attach = $("#pan_attach").val();
            // Bank Details
            var accunt_type = $("#accunt_type").val();
            var domtic_account_no = $("#domtic_account_no").val();
            var domtic_banknm = $("#domtic_banknm").val();
            var domtic_branchnam = $("#domtic_branchnam").val();
            var domtic_ifsc = $("#domtic_ifsc").val();
            var intrntnal_account_no = $("#intrntnal_account_no").val();
            var intrntnal_banknm = $("#intrntnal_banknm").val();
            var intrntnal_branchnam = $("#intrntnal_branchnam").val();
            var swift_code = $("#swift_code").val();
            var bnkdtls_attch = $("#bnkdtls_attch").val();
            var bhimscrnshot_attch = $("#bhimscrnshot_attch").val();
            var old_bnkdtls_attch = $("#old_bnkdtls_attch").val();
            var old_bhimscrnshot_attch = $("#old_bhimscrnshot_attch").val();
            var reqmsg = $("#reqmsg").val();
            var domtic_reaccount_no = $("#reenter_account_no").val();
            var intrntnal_reaccount_no = $("#reenter_intrnal_account_no").val();

            // Checking for Blank Fields.
            if (group_subtype == '') {
                $("#group_subtypemsg").html("! Select The Group Sub type For Creditor");
                $("#errorgroup_subtype").show().delay(6000).fadeOut();
                $('#group_subtype').css("border", "1px solid #ec1313");
                $('#group_subtype').focus();
                return false;
            } else if (prmcontact == '') {
                $("#prmcontactmsg").html("! Mention The Primary Contact Name");
                $("#errorprmcontact").show().delay(6000).fadeOut();
                $('#prmcontact').css("border", "1px solid #ec1313");
                $('#prmcontact').focus();
                return false;
            } else if (!isNaN(prmcontact)) {
                $("#prmcontactmsg").html("! The Primary Contact Name should be in letters");
                $("#errorprmcontact").show().delay(6000).fadeOut();
                $('#prmcontact').css("border", "1px solid #ec1313");
                $('#prmcontact').focus();
                return false;
            } else if (companynm == '') {
                $("#companynmmsg").html("! Mention The Company Name");
                $("#errorcompanynm").show().delay(6000).fadeOut();
                $('#companynm').css("border", "1px solid #ec1313");
                $('#companynm').focus();
                return false;
            } else if (group_subtype != '73' && cusmail == '') {
                $("#cusmailmsg").html("! Mention The email");
                $("#errorcusmail").show().delay(6000).fadeOut();
                $('#cusmail').css("border", "1px solid #ec1313");
                $('#cusmail').focus();
                return false;
            } else if (!re.test(cusmail) && group_subtype != '73') {
                $("#cusmailmsg").html("! invalid email id");
                $("#errorcusmail").show().delay(6000).fadeOut();
                $('#cusmail').css("border", "1px solid #ec1313");
                $('#cusmail').focus();
                return false;
            } else if (workph == '') {
                $("#workphmmsg").html("!Provide The Work Phone Number");
                $("#errorworkph").show().delay(6000).fadeOut();
                $('#workph').css("border", "1px solid #ec1313");
                $('#workph').focus();
                return false;
            } else if (isNaN(workph)) {
                $("#workphmmsg").html("!The Work Phone Number should be in digits only");
                $("#errorworkph").show().delay(6000).fadeOut();
                $('#workph').css("border", "1px solid #ec1313");
                $('#workph').focus();
                return false;
            } else if (dsgntn == '') {
                $("#dsgntnmsg").html("!Provide The designation");
                $("#errordsgntn").show().delay(6000).fadeOut();
                $('#dsgntn').css("border", "1px solid #ec1313");
                $('#dsgntn').focus();
                return false;
            } else if (dprtmnt == '') {
                $("#dprtmntmsg").html("!Provide The department");
                $("#errordprtmnt").show().delay(6000).fadeOut();
                $('#dprtmnt').css("border", "1px solid #ec1313");
                $('#dprtmnt').focus();
                return false;
            } else if (gsttreat == '') {
                $("#gsttreatmsg").html("!Select The GST Treatment");
                $("#errorgsttreat").show().delay(6000).fadeOut();
                $('#gsttreat').css("border", "1px solid #ec1313");
                $('#gsttreat').focus();
                return false;
            } else if (supplyplace == '') {
                $("#supplyplacemsg").html("!Select The supply place");
                $("#errorsupplyplace").show().delay(6000).fadeOut();
                $('#supplyplace').css("border", "1px solid #ec1313");
                $('#supplyplace').focus();
                return false;
            } else if (getradioval == '1' && (gsttreat == 'Registered Business - Regular' || gsttreat == 'Registered Business - Composition') && gstin_val == '') {
                $("#gstinvalmsg").html("! Mention GSTIN / UIN");
                $("#errorgstinval").show().delay(6000).fadeOut();
                $('#gstin').css("border", "1px solid #ec1313");
                $('#gstin').focus();
                return false;
            } else if (getradioval == '2' && exmrsnval == '') {
                $("#exmrsnmsg").html("! Mention Exemption Reason");
                $("#errorexmrsn").show().delay(6000).fadeOut();
                $('#exmrsnval').css("border", "1px solid #ec1313");
                $('#exmrsnval').focus();
                return false;
            } else if (getradioval == '1' && (gsttreat == 'Registered Business - Regular' || gsttreat == 'Registered Business - Composition') && gstin_attach == '') {
                $("#gstinmsg").html("! Attach The GSTIN / UIN");
                $("#errorgstinattach").show().delay(6000).fadeOut();
                $('#gstin_attach').css("border", "1px solid #ec1313");
                $('#gstin_attach').focus();
                return false;
            }
            else if (!validateAttachment('gstin_attach','GSTIN Document',['jpg', 'jpeg', 'png', 'pdf'],3)) {
                return false;
            }
            else if (!skipPanTan && getradiopantanval == '0' && pan_val == '') {
                $("#panmsg").html("!Mention the PAN");
                $("#errorpan").show().delay(6000).fadeOut();
                $('#pan').css("border", "1px solid #ec1313");
                $('#pan').focus();
                return false;
            } else if (!skipPanTan && getradiopantanval == '0' && !regex.test(pan_val)) {
                $("#panmsg").html("!Incorrect PAN");
                $("#errorpan").show().delay(6000).fadeOut();
                $('#pan').css("border", "1px solid #ec1313");
                $('#pan').focus();
                return false;
            } else if (!skipPanTan && getradiopantanval != '0' && tan == '') {
                $("#tanmsg").html("!Mention the TAN");
                $("#errortan").show().delay(6000).fadeOut();
                $('#tan').css("border", "1px solid #ec1313");
                $('#tan').focus();
                return false;
            } else if (!skipPanTan && getradiopantanval != '0' && !regex_tan.test(tan)) {
                $("#tanmsg").html("!Incorrect TAN");
                $("#errortan").show().delay(6000).fadeOut();
                $('#tan').css("border", "1px solid #ec1313");
                $('#tan').focus();
                return false;
            } else if (!skipPanTan && getradioval == '1' && pan_attach == '') {
                $("#pan_tan_attachmsg").html("! Please upload Pan/Tan attachment file");
                $("#errorpan_attach").show().delay(6000).fadeOut();
                $('#pan_attach').css("border", "1px solid #ec1313");
                $('#pan_attach').focus();
                return false;
            }
            else if (!validateAttachment('pan_attach','PAN/TAN Document',['jpg', 'jpeg', 'png', 'pdf'],3)) {
                return false;
            }
            else if (!validateOtherAttachments(3)) {
                return false;
            }
            else if (bilattn == '') {
                $('#group_subtype,#salutation, #prmcontact, #companynm, #workph, #website, #gsttreat, #supplyplace').css("border", "1px solid #D3D3D3");
                alert("Please Move to next Tab!");
                $("#bilattnmsg").html("!Mention The Billing Attention");
                $("#errorbilattn").show().delay(6000).fadeOut();
                $('#bilattn').css("border", "1px solid #ec1313");
                $('#bilattn').focus();
                return false;
            } else if (bilcntry == '') {
                $("#bilcntrynmsg").html("!Mention The Billing Country Name");
                $("#errorbilcntry").show().delay(6000).fadeOut();
                $('#bilcntry').css("border", "1px solid #ec1313");
                $('#bilcntry').focus();
                return false;
            } else if (biladd == '') {
                $("#biladdmsg").html("!Mention The Billing Address");
                $("#errorbiladd").show().delay(6000).fadeOut();
                $('#biladd').css("border", "1px solid #ec1313");
                $('#biladd').focus();
                return false;
            } else if (bilcity == '') {
                $("#bilcitymsg").html("!Mention The Billing City");
                $("#errorbilcity").show().delay(6000).fadeOut();
                $('#bilcity').css("border", "1px solid #ec1313");
                $('#bilcity').focus();
                return false;
            } else if (bilstate == '') {
                $("#bilstatemsg").html("!Mention The Billing State");
                $("#errorbilstate").show().delay(6000).fadeOut();
                $('#bilstate').css("border", "1px solid #ec1313");
                $('#bilstate').focus();
                return false;
            } else if (bilzip == '') {
                $("#bilzipmsg").html("!Mention The Zip Code");
                $("#errorbilzip").show().delay(6000).fadeOut();
                $('#bilzip').css("border", "1px solid #ec1313");
                $('#bilzip').focus();
                return false;
            } else if (bilcntry != 'UK' && !isValidZip.test(bilzip)) {
                $("#bilzipmsg").html("!Write The Correct Zip Code.It should Be Six Digits");
                $("#errorbilzip").show().delay(6000).fadeOut();
                $('#bilzip').css("border", "1px solid #ec1313");
                $('#bilzip').focus();
                return false;
            } else if (bilcntry == 'UK' && !isVldUK.test(bilzip)) {
                $("#bilzipmsg").html("!Write The Correct Zip Code");
                $("#errorbilzip").show().delay(6000).fadeOut();
                $('#bilzip').css("border", "1px solid #ec1313");
                $('#bilzip').focus();
                return false;
            } else if (bilphone == '') {
                $("#bilphonemsg").html("!Mention The Billing Phone Number");
                $("#errorbilphone").show().delay(6000).fadeOut();
                $('#bilphone').css("border", "1px solid #ec1313");
                $('#bilphone').focus();
                return false;
            } else if (isNaN(bilphone)) {
                $("#bilphonemsg").html("!The Phone Number should be in digits only");
                $("#errorbilphone").show().delay(6000).fadeOut();
                $('#bilphone').css("border", "1px solid #ec1313");
                $('#bilphone').focus();
                return false;
            } else if (shpattn == '') {
                $("#shpattnmsg").html("!Mention The Shipping Attention");
                $("#errorshpattn").show().delay(6000).fadeOut();
                $('#shpattn').css("border", "1px solid #ec1313");
                $('#shpattn').focus();
                return false;
            } else if (shpcntry == '') {
                $("#shpcntrymsg").html("!Mention The Shipping Country");
                $("#errorshpcntry").show().delay(6000).fadeOut();
                $('#shpcntry').css("border", "1px solid #ec1313");
                $('#shpcntry').focus();
                return false;
            } else if (shpadd == '') {
                $('#shpadd').focus();
                $("#shpaddmsg").html("!Mention The Shipping Address");
                $("#errorshpadd").show().delay(6000).fadeOut();
                $('#shpadd').css("border", "1px solid #ec1313");
                $('#shpadd').focus();
                return false;
            } else if (shpcity == '') {
                $("#shpcitymsg").html("!Mention The Shipping City");
                $("#errorshpcity").show().delay(6000).fadeOut();
                $('#shpcity').css("border", "1px solid #ec1313");
                $('#shpcity').focus();
                return false;
            } else if (shpstate == '') {
                $("#shpstatemsg").html("!Mention The Shipping State!");
                $("#errorshpstate").show().delay(6000).fadeOut();
                $('#shpstate').css("border", "1px solid #ec1313");
                $('#shpstate').focus();
                return false;
            } else if (shpzip == '') {
                $("#shpzipmsg").html("!Mention The Zip Code");
                $("#errorshpzip").show().delay(6000).fadeOut();
                $('#shpzip').css("border", "1px solid #ec1313");
                $('#shpzip').focus();
                return false;
            } else if (shpcntry != 'UK' && !isValidZipshpzp.test(shpzip)) {
                $("#shpzipmsg").html("!Write The Correct Zip Code.It should Be Six Digits");
                $("#errorshpzip").show().delay(6000).fadeOut();
                $('#shpzip').css("border", "1px solid #ec1313");
                $('#shpzip').focus();
                return false;
            } else if (shpcntry == 'UK' && !isVldUKshpzp.test(shpzip)) {
                $("#shpzipmsg").html("!Write The Correct Zip Code");
                $("#errorshpzip").show().delay(6000).fadeOut();
                $('#shpzip').css("border", "1px solid #ec1313");
                $('#shpzip').focus();
                return false;
            } else if (shpphone == '') {
                $("#shpphonemsg").html("!Mention The Shipping Attention");
                $("#errorshpphone").show().delay(6000).fadeOut();
                $('#shpphone').css("border", "1px solid #ec1313");
                $('#shpphone').focus();
                return false;
            } else if (accunt_type == '') {
                $('#bilattn,#bilcntry,#biladd,#bilcity,#bilstate, #bilphone,#shpattn,#shpcntry, #shpadd, #shpcity, #shpstate, #shpzip, #shpphone')
                    .css("border", "1px solid #D3D3D3");
                alert("Please Move to next Tab!");
                $('#accunt_typemsg').html("Select The Account Type !");
                $('#erroraccunt_type').show().delay(6000).fadeOut();
                $('#accunt_typediv').focus();
                return false;
            } else if (bnkdtls_attch == '' && old_bnkdtls_attch == '') {
                $('#bnkdtls_attchmsg').html("Provide Bank Details Attachment !");
                $('#errorbnkdtls_attch').show().delay(6000).fadeOut();
                $('#bnkdtls_attch').focus();
                return false;
            }
            else if (!validateAttachment('bnkdtls_attch','Bank Details Attachment',['jpg', 'jpeg', 'png'],3)) {
                return false;
            }
            else if (bhimscrnshot_attch == '' && old_bhimscrnshot_attch == '') {
                $('#bhimscrnshot_attchmsg').html("Provide Bhim Screenshot Attachment !");
                $('#errorbhimscrnshot_attch').show().delay(6000).fadeOut();
                $('#bhimscrnshot_attch').focus();
                return false;
            }
            else if (!validateAttachment('bhimscrnshot_attch','BHIM Screenshot',['jpg', 'jpeg', 'png'],3)) {
                return false;
            }
            else if (accunt_type == 'Domestic' && domtic_account_no == '') {
                $('#domtic_account_nomsg').html("Enter The Account Number !");
                $('#errordomtic_account_no').show().delay(6000).fadeOut();
                $('#domtic_account_no').focus();
                return false;
            } else if (accunt_type == 'Domestic' && domtic_account_no.length < 9) {
                $('#domtic_account_nomsg').html("Account number must be at least 9 digits long.");
                $('#errordomtic_account_no').show().delay(6000).fadeOut();
                $('#domtic_account_no').focus();
                return false;
            } else if (accunt_type == 'Domestic' && domtic_reaccount_no == '') {
                $('#reenter_account_nomsg').html("Enter The Account Number !");
                $('#errorreenter_account_no').show().delay(6000).fadeOut();
                $('#reenter_account_no').focus();
                return false;
            } else if (domtic_reaccount_no != domtic_account_no) {
                $('#reenter_account_nomsg').html(
                    "Account number and Re-enter account number dose not match !");
                $('#errorreenter_account_no').show().delay(6000).fadeOut();
                $('#reenter_account_no').focus();
                return false;
            } else if (accunt_type == 'Domestic' && domtic_banknm == '') {
                $('#domtic_banknmmsg').html("Enter The Bank Name !");
                $('#errordomtic_banknm').show().delay(6000).fadeOut();
                $('#domtic_banknm').focus();
                return false;
            } else if (accunt_type == 'Domestic' && domtic_branchnam == '') {
                $('#domtic_branchnammsg').html("Enter The Branch Name !");
                $('#errordomtic_branchnam').show().delay(6000).fadeOut();
                $('#domtic_branchnam').focus();
                return false;
            } else if (accunt_type == 'Domestic' && domtic_ifsc == '') {
                $('#domtic_ifscmsg').html("Enter The IFSC Code !");
                $('#errordomtic_ifsc').show().delay(6000).fadeOut();
                $('#domtic_ifsc').focus();
                return false;
            } else if (accunt_type == 'Domestic' && domtic_ifsc != '') {
                let ifsc = domtic_ifsc.toUpperCase().trim();
                $('#domtic_ifsc').val(ifsc);
                const isValid = /^[A-Z]{4}0[A-Z0-9]{6}$/.test(ifsc);

                if (!isValid) {
                    $('#domtic_ifscmsg').html("Enter a valid IFSC Code!");
                    $('#errordomtic_ifsc').show().delay(6000).fadeOut();
                    $('#domtic_ifsc').focus();
                    return false;
                } else if (reqmsg == '') {
                    $('#reqmsgmsg').html("Enter Message Or Remarks !");
                    $('#errorreqmsg').show().delay(6000).fadeOut();
                    $('#reqmsg').focus();
                    return false;
                } else {
                    return true;
                }
            } else if (accunt_type == 'International' && intrntnal_account_no == '') {
                $('#intrntnal_account_nomsg').html("Enter The Account Number !");
                $('#errorintrntnal_account_no').show().delay(6000).fadeOut();
                $('#intrntnal_account_no').focus();
                return false;
            } else if (accunt_type == 'International' && intrntnal_account_no.length < 9) {
                $('#intrntnal_account_nomsg').html("Account number must be at least 9 digits long.");
                $('#errorintrntnal_account_no').show().delay(6000).fadeOut();
                $('#intrntnal_account_no').focus();
                return false;
            } else if (accunt_type == 'International' && intrntnal_reaccount_no == '') {
                $('#reenter_intrnal_account_nomsg').html("Enter The Account Number !");
                $('#errorreenter_intrnal_account_no').show().delay(6000).fadeOut();
                $('#reenter_intrnal_account_no').focus();
                return false;
            } else if (intrntnal_reaccount_no != intrntnal_account_no) {
                $('#reenter_intrnal_account_nomsg').html(
                    "Account number and Re-enter account number dose not match !");
                $('#errorreenter_intrnal_account_no').show().delay(6000).fadeOut();
                $('#reenter_intrnal_account_no').focus();
                return false;
            } else if (accunt_type == 'International' && intrntnal_banknm == '') {
                $('#intrntnal_banknmmsg').html("Enter The Bank Name !");
                $('#errorintrntnal_banknm').show().delay(6000).fadeOut();
                $('#intrntnal_banknm').focus();
                return false;
            } else if (accunt_type == 'International' && intrntnal_branchnam == '') {
                $('#intrntnal_branchnammsg').html("Enter The Branch Name !");
                $('#errorintrntnal_branchnam').show().delay(6000).fadeOut();
                $('#intrntnal_branchnam').focus();
                return false;
            } else if (accunt_type == 'International' && swift_code == '') {
                $('#swift_codemsg').html("Enter The SWIFT Code !");
                $('#errorswift_code').show().delay(6000).fadeOut();
                $('#swift_code').focus();
                return false;
            } else if (accunt_type == 'International' && swift_code !== '') {
                let swift = swift_code.toUpperCase().trim();
                $('#swift_code').val(swift);
                const isValid = /^[A-Z]{4}[A-Z]{2}[A-Z0-9]{2}([A-Z0-9]{3})?$/.test(swift);

                if (!isValid) {
                    $('#swift_codemsg').html("Enter a valid SWIFT Code!");
                    $('#errorswift_code').show().delay(6000).fadeOut();
                    $('#swift_code').focus();
                    return false;
                } else if (reqmsg == '') {
                    $('#reqmsgmsg').html("Enter Message Or Remarks !");
                    $('#errorreqmsg').show().delay(6000).fadeOut();
                    $('#reqmsg').focus();
                    return false;
                } else {
                    return true;
                }
            } else if (reqmsg == '') {
                $('#reqmsgmsg').html("Enter Message Or Remarks !");
                $('#errorreqmsg').show().delay(6000).fadeOut();
                $('#reqmsg').focus();
                return false;
            } else {
                return true;
            }
        });
    });
</script>
<script>
    // Function to check if PAN field is not empty
    function isPANNotEmpty() {
        var panValue = document.getElementById("pan").value;
        return panValue.trim() !== "";
    }

    // Function to check if TAN field is not empty
    function isTANNotEmpty() {
        var tanValue = document.getElementById("tan").value;
        return tanValue.trim() !== "";
    }

    // Function to clear the other field if one field is not empty
    function clearOtherField(fieldId) {
        var otherFieldId = fieldId === "pan" ? "tan" : "pan";
        var otherFieldValue = document.getElementById(otherFieldId).value;

        if (otherFieldValue.trim() !== "") {
            document.getElementById(otherFieldId).value = "";
        }
    }

    // Function to handle input event on PAN field
    function handlePANInput() {
        if (isPANNotEmpty()) {
            clearOtherField("pan");
        }
    }

    // Function to handle input event on TAN field
    function handleTANInput() {
        if (isTANNotEmpty()) {
            clearOtherField("tan");
        }
    }

    // Attach event listeners to input fields
    document.getElementById("pan").addEventListener("input", handlePANInput);
    document.getElementById("tan").addEventListener("input", handleTANInput);
</script>
<script type="text/javascript">
    $(document).ready(function() {
        document.getElementById("showReason").style.display = 'none'
        $("input[type='radio']").change(function() {
            if ($(this).val() == "Tax Exempt") {
                document.getElementById("getradioval").value = "2";
                document.getElementById("showReason").style.display = 'block'
                document.getElementById("showtaxemptn").style.display = 'none'
            }

            if ($(this).val() == "Taxable") {
                document.getElementById("getradioval").value = "1";
                document.getElementById("showReason").style.display = 'none'
                document.getElementById("showtaxemptn").style.display = 'block'
            }
        });
    });

    $(document).ready(function() {
        $("input[name='pan_or_tan_prefer']").change(function() {
            if ($(this).val() == "Pan") {
                $("#showpan").show();
                $("#showtan").hide();
                $("#getradiopantanval").val(0);
            } else if ($(this).val() == "Tan") {
                $("#showpan").hide();
                $("#showtan").show();
                $("#getradiopantanval").val(1);
            }
        });
        $("input[name='pan_or_tan_prefer']:checked").trigger("change");
    });

    $(document).ready(function() {
        var max_fields = 7; //Maximum input boxes allowed
        var wrapper = $(".input_fields_wrap"); //Fields wrapper
        var add_button = $(".add_field_button"); //Add button ID

        var x = 1; //initlal text box count
        var s = 2;
        $(add_button).click(function(e) { //on add input button click
            e.preventDefault();
            if (x < max_fields) { //max input box allowed
                x++; //text box increment
                $(wrapper).append('<div class="col-lg-12" id="append"> <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">   <div class="form-group">        <input type="text" class="form-control other_name" name="other_name[]" id="other_name' + s + '"  placeholder="Enter Name" autocomplete="off"> </div>   </div><div class="col-lg-3 col-md-6 col-sm-6 col-xs-6"><div class="form-group"> <input type="file" class="form-control" name="other_attach[]" id="other_attach' + s + '" placeholder="Mention GSTIN/UIN" autocomplete="off"></div></div><button type="button" class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button> </div>'); //add input box
            }
        });
        s++;
        $(wrapper).on("click", ".remove_field", function(e) { //user click on remove text
            e.preventDefault();
            $(this).parent('#append').remove();
            x--;
        })

    });

    function rmve(k) {
        $("#rmvbm" + k).remove();
    }

    if (window.history.replaceState) {
        history.replaceState(null, null, window.location.href);
    }
</script>

<script>
    function getShipDtls() {

        var bilattn = document.getElementById("bilattn");
        var shpattn = document.getElementById("shpattn");
        var attn = bilattn.value;
        shpattn.value = attn;

        var bilcntry = document.getElementById("bilcntry");
        var shpcntry = document.getElementById("shpcntry");
        var cntry = bilcntry.value;
        shpcntry.value = cntry;

        var biladd = document.getElementById("biladd");
        var shpadd = document.getElementById("shpadd");
        var addrs = biladd.value;
        shpadd.value = addrs;

        var bilcity = document.getElementById("bilcity");
        var shpcity = document.getElementById("shpcity");
        var city = bilcity.value;
        shpcity.value = city;

        var bilstate = document.getElementById("bilstate");
        var shpstate = document.getElementById("shpstate");
        var state = bilstate.value;
        shpstate.value = state;

        var bilzip = document.getElementById("bilzip");
        var shpzip = document.getElementById("shpzip");
        var zip = bilzip.value;
        shpzip.value = zip;

        var bilphone = document.getElementById("bilphone");
        var shpphone = document.getElementById("shpphone");
        var phone = bilphone.value;
        shpphone.value = phone;

        var bilfax = document.getElementById("bilfax");
        var shpfax = document.getElementById("shpfax");
        var fax = bilfax.value;
        shpfax.value = fax;
    }
    $(document).ready(function() { //allow only number
        $('.numbr').each(function() {
            $(this).keyup(function() {
                this.value = this.value.replace(/[^a-zA-Z0-9]/g, '');
            });
        });
    });

    // santosh
    $('.attmt').on('change', function() {
        const file = this.files[0];

        if (!file) return;

        const validTypes = ['image/jpeg', 'image/png', 'image/jpg'];
        const fileName = file.name.toLowerCase();
        const validExtensions = ['.jpg', '.jpeg', '.png'];

        const isValidType = validTypes.includes(file.type);
        const isValidExtension = validExtensions.some(ext => fileName.endsWith(ext));

        if (!isValidType || !isValidExtension) {
            alert('Only JPG, JPEG, and PNG files are allowed.');

            $(this).val(''); // reset input
        }
    });
</script>