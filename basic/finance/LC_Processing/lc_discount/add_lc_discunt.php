<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../workflownotif.php');  // Workflow Notification 
include_once('../../../approvalmatrixfunction.php'); /// dynamic approval
require_once('../../../new_header.php'); //-  for header
include_once('../../payment/supplierPayment/modelsForDetailsViewPage.php'); /// dynamic approval
include_once "../../../erp_reports/all_activity/function.php";
date_default_timezone_set("Asia/Calcutta"); //- for time zone

// error_reporting(E_ALL);
// ini_set('display_errors', 1);
?>
<!--------------Script for Date timepicker------------------------------->

<script src="<?php echo SITE_URL; ?>/basic/js/moment-with-locales.min.js"></script>
<script src="<?php echo SITE_URL; ?>/basic/js/bootstrap-datetimepicker.min.js"></script>
<!--------------Script for Date timepicker------------------------------->
<title>LC Discounting Request: Suryam Group</title>
<?php
$menulink_url = 'finance/LC_Processing/lc_discount/lc_discunt_list_apvl.php';
$menuid = getMenuById($con, $menulink_url); // provide menu id
$sessionid = $_SESSION['ERP_SESS_ID']; //- session id 
$deptid = getdeptid($con, $sessionid); //- department id
$present_date = date('Y-m-d H:i:s');
$ip_address = $_SERVER['REMOTE_ADDR']; //-ip address

function compressAndMoveImage($sourcePath, $destinationPath)
{
    $info = getimagesize($sourcePath);

    if (isset($info['mime'])) {
        $img = null;

        if ($info['mime'] == "image/jpeg") {
            $img = imagecreatefromjpeg($sourcePath);
        } elseif ($info['mime'] == "image/png") {
            $img = imagecreatefrompng($sourcePath);
        }

        if (isset($img)) {
            imagejpeg($img, $destinationPath, 20); // Compress and save image
            return true;
        }
    }
    return false;
}
// Add query

if (isset($_POST['sbmt'])) {
    mysqli_begin_transaction($con);
    try {
        /* ================= MASTER INSERT ================= */
        $lcreqID        = mysqli_real_escape_string($con, $_POST['lcreqID']);
        $lc_no_id       = mysqli_real_escape_string($con, $_POST['lc_no']);
        $lc_dt          = mysqli_real_escape_string($con, $_POST['lc_dt']);
        $lc_amnt        = mysqli_real_escape_string($con, $_POST['lc_amnt']);
        $org_id         = mysqli_real_escape_string($con, $_POST['org_id']);
        $prj_id         = mysqli_real_escape_string($con, $_POST['prj_id']);
        $subprj_id      = mysqli_real_escape_string($con, $_POST['subprj_id']);
        $suplr_id       = mysqli_real_escape_string($con, $_POST['suplr_id']);
        $discunt_bnk_id = mysqli_real_escape_string($con, $_POST['discunt_bnk_id']);
        $boe_no         = mysqli_real_escape_string($con, $_POST['boe_no']);
        $msg            = mysqli_real_escape_string($con, $_POST['msg']);
        $totl_amt_discunt = mysqli_real_escape_string($con, $_POST['totl_amt_discunt']);

        $dcbal           = mysqli_real_escape_string($con, $_POST['dcbal']);
        $crlim           = mysqli_real_escape_string($con, $_POST['crlim']);
        $inprcsAmntS     = mysqli_real_escape_string($con, $_POST['inprocessAmntS']);
        $blncAmntSuplr   = mysqli_real_escape_string($con, $_POST['balnceAmntSuplr']);
        $prj_value       = mysqli_real_escape_string($con, $_POST['subprj_value']);
        $prjCrL          = mysqli_real_escape_string($con, $_POST['SprjCrL']);
        $prjDRCRbalance  = mysqli_real_escape_string($con, $_POST['sprjDRCRbalance']);
        $prj_InprcesAmnt = mysqli_real_escape_string($con, $_POST['totInprcesAmntSubprjwise']);
        $prj_blnc        = mysqli_real_escape_string($con, $_POST['subprj_Incvalue']);

        $grand_total_po_balance = mysqli_real_escape_string($con, $_POST['totl_po_balance'] ?? 0);


        /* ================= VALIDATION: PO Balance vs Project Balance ================= */
            // $total_po_balance = 0;
            // if (isset($_POST['po_details']) && is_array($_POST['po_details'])) {
            //     foreach ($_POST['po_details'] as $invId => $poList) {
            //         foreach ($poList as $po) {
            //             if (empty($po['checked'])) continue;
            //             $total_po_balance += floatval($po['balance'] ?? 0);
            //         }
            //     }
            // }

            // // Parse project balance (handle Dr/Cr sign)
            // $project_balance_raw = trim($_POST['subprj_Incvalue'] ?? '0');
            // $project_balance = 0;

            // if ($project_balance_raw !== '') {
            //     $upper = strtoupper($project_balance_raw);
            //     $isDr = strpos($upper, 'DR') !== false;
            //     $isCr = strpos($upper, 'CR') !== false;
            //     $numeric = preg_replace('/[^0-9.\-]/', '', $project_balance_raw);
            //     $project_balance = floatval($numeric); 

            //     if ($isDr) {
            //         $project_balance = -abs($project_balance);
            //     } elseif ($isCr) {
            //         $project_balance = abs($project_balance);
            //     }
            // }

            // if ($total_po_balance > $project_balance) {
            //     throw new Exception(
            //         "Total PO Balance Amount (" . number_format($total_po_balance, 2) . 
            //         ") cannot exceed Project Balance Amount (" . number_format($project_balance, 2) . ")."
            //     );
            // }


        $dt = DateTime::createFromFormat('d/m/Y', $_POST['boe_dt']);
        if (!$dt) {
            throw new Exception("Invalid BOE Date");
        }
        $boe_date = $dt->format('Y-m-d');

        $status = 1;
        $aproval_status = 0;
        $stage_no = 0;
        $approved_by = 0;
        $remark = 'Request Raised';
        $purpose = mysqli_real_escape_string($con, $_POST['purpose']);
        $purpose_id = mysqli_real_escape_string($con, $_POST['purpose_value']);

        $insrt_dtls = mysqli_query($con, "INSERT INTO fin_lc_discunt
                (lc_no_id,lcreqID,lc_dt,lc_amnt,org_id,prj_id,subprj_id,suplr_id,dcbal,crlim,inprcsAmntS,blncAmntSuplr,prj_value,prjCrL,prjDRCRbalance,prj_InprcesAmnt,prj_blnc,
                 discunt_bnk_id,boe_no,boe_dt,msg,totl_amt_discunt,`status`,
                 created_by,created_dt,aproval_status,stage_no,approved_by,purpose,partyType,total_po_balance)
                VALUES
                ('$lc_no_id','$lcreqID','$lc_dt','$lc_amnt','$org_id','$prj_id','$subprj_id','$suplr_id','$dcbal','$crlim','$inprcsAmntS','$blncAmntSuplr','$prj_value','$prjCrL','$prjDRCRbalance','$prj_InprcesAmnt','$prj_blnc',
                 '$discunt_bnk_id','$boe_no','$boe_date','$msg','$totl_amt_discunt','$status',
                 '$sessionid','$present_date','$aproval_status','$stage_no','$approved_by','$purpose','$purpose_id','$grand_total_po_balance')
            ");

        if (!$insrt_dtls) {
            throw new Exception(mysqli_error($con));
        }

        $last_insert = mysqli_insert_id($con);
        $unqId = "LCD000" . $last_insert;
        mysqli_query($con, "UPDATE fin_lc_discunt SET lcd_uniqueId='$unqId' WHERE id='$last_insert'");

        /* ================= INVOICE + PO DETAILS ================= */

        foreach ($_POST as $key => $val) {
            if (strpos($key, 'check_inv') === 0 && is_array($val)) {

                $num = str_replace('check_inv', '', $key);
                if (!isset($_POST['po_details'][$num])) continue;

                $lcasgndtls_id   = $_POST["lcasgndtls_id$num"];
                $invc_id         = $_POST["invc_id$num"];
                $prj_dispatch_id = $_POST["prj_dispatch_id$num"];
                $PO_uniq_id      = $_POST["PO_uniq_id$num"];
                $invoice_number  = $_POST["invoice_number$num"];
                $invcdt          = $_POST["invcdt$num"];
                $invcamnt        = $_POST["invcamnt$num"];
                $invc_inPrcss    = $_POST["inprocess_amnt$num"];
                $invc_Paid_amnt  = $_POST["paid_amnt$num"];
                $invc_blnc_amnt  = $_POST["blnc_amnt$num"];
                $trade_inPrcs_amnt = $_POST["trade_inprocess_amnt$num"];
                $trade_paid_amnt = $_POST["trade_paid_amnt$num"];
                $inv_req_amnt    = $_POST["reqamnt$num"];
                $inv_total_po_balance = mysqli_real_escape_string($con, $_POST["po_total_balance$num"] ?? 0);


                // ===== Invoice DB totals =====
                $inv_inprocess = mysqli_fetch_object(mysqli_query($con, "SELECT IFNULL(SUM(a.reqamnt),0) amt
                        FROM fin_lc_discunt_invcdtls a
                        INNER JOIN fin_lc_discunt b ON a.lc_discunt_id=b.id
                        INNER JOIN fin_lcasgn_dtls AS c ON c.id = a.lcasgndtls_id
                        WHERE a.invoice_number='$invoice_number'
                          AND b.aproval_status != '6'
                          AND c.aprv_status = '1' AND c.paid_status = '0'
                    "));

                //inprocess Trade amount invoice wise
                $trade_in_process = mysqli_query($con, "SELECT IFNULL(SUM(a.amount),0) trade_inprocess_amnt FROM fin_rxil_discounting_details a INNER JOIN fin_lc_rxil_report b ON a.discounting_id = b.discounting_id LEFT JOIN fin_payment_entry_rxil_dtls AS z ON z.inv_no = a.invoice_no LEFT JOIN fin_payment_entry_rxil AS erx ON erx.id = z.payEntRxil_id LEFT JOIN fin_payment_entry AS entr ON entr.id = erx.payent_id AND entr.pay_approval_stat NOT IN ('2','3') WHERE b.inv_no = '$invoice_number' AND a.status NOT IN('1','6')");
                $result_Trade_in_process = mysqli_fetch_object($trade_in_process);

                //paid amount invoice wise
                $trade_Paid_LC = mysqli_query($con, "SELECT IFNULL(SUM(a.amount),0) paid_trade_amnt FROM fin_rxil_discounting_details a INNER JOIN fin_lc_rxil_report b ON a.discounting_id = b.discounting_id LEFT JOIN fin_payment_entry_rxil_dtls AS z ON z.inv_no = a.invoice_no LEFT JOIN fin_payment_entry_rxil AS erx ON erx.id = z.payEntRxil_id LEFT JOIN fin_payment_entry AS entr ON entr.id = erx.payent_id WHERE b.inv_no = '$invoice_number' AND a.status = '1' AND entr.pay_approval_stat = '2' ");
                $result_Trade_paid = mysqli_fetch_object($trade_Paid_LC);

                $inv_paid = mysqli_fetch_object(mysqli_query($con, "
                        SELECT IFNULL(SUM(a.reqamnt),0) amt
                        FROM fin_lc_discunt_invcdtls a
                        INNER JOIN fin_lc_discunt b ON a.lc_discunt_id=b.id
                        INNER JOIN fin_lcasgn_dtls AS c ON c.id = a.lcasgndtls_id
                        WHERE a.invoice_number='$invoice_number'
                          AND b.aproval_status NOT IN ('6','0','3','2','4') AND c.aprv_status = '1' AND c.paid_status = '1'
                    "));

                $local_invoice_sum = 0;

                foreach ($_POST['po_details'][$num] as $po) {

                    if (empty($po['checked'])) continue;

                    $po_num   = $po['po_no'];
                    $po_id    = $po['po_id'];
                    $po_amnt  = $po['po_amount'];
                    $Lc_amnt  = $po['po_lc_amount'];
                    $reqamnt  = $po['req_amount'];
                    $po_in_process_amnt  = $po['in_process'];
                    $po_paid_amnt        = $po['paid'];
                    $po_balance_amnt     = $po['balance'];

                    $currency = mysqli_real_escape_string($con, $po['currency'] ?? '');
                    $rate     = mysqli_real_escape_string($con, $po['rate'] ?? 0);

                    if ($reqamnt <= 0) {
                        throw new Exception("Invalid request amount for PO $po_num");
                    }

                    // ===== PO DB totals =====
                    $po_inprocess = mysqli_fetch_object(mysqli_query($con, "
                            SELECT IFNULL(SUM(a.reqamnt),0) amt
                            FROM fin_lc_discunt_invcdtls a
                            INNER JOIN fin_lc_discunt b ON a.lc_discunt_id=b.id
                            WHERE a.po_num='$po_num'
                              AND b.aproval_status NOT IN ('6')
                        "));

                    $po_paid = mysqli_fetch_object(mysqli_query($con, "
                            SELECT IFNULL(SUM(a.reqamnt),0) amt
                            FROM fin_lc_discunt_invcdtls a
                            INNER JOIN fin_lc_discunt b ON a.lc_discunt_id=b.id
                            WHERE a.po_num='$po_num'
                              AND b.aproval_status IN ('5')
                        "));

                    $invoice_balance =
                        $invcamnt - $inv_inprocess->amt - $inv_paid->amt - $local_invoice_sum - $result_Trade_paid->paid_trade_amnt - $result_Trade_in_process->trade_inprocess_amnt;

                    $po_balance =
                        $po_amnt - $po_inprocess->amt - $po_paid->amt;

                    if ($reqamnt > $invoice_balance) {
                        throw new Exception("Invoice balance exceeded for $invoice_number");
                    }

                    if ($reqamnt > $po_balance) {
                        throw new Exception("PO balance exceeded for $po_num");
                    }

                    $local_invoice_sum += $reqamnt;

                    // ===== INSERT DETAILS =====
                    $res = mysqli_query($con, "INSERT INTO fin_lc_discunt_invcdtls
                            (lc_discunt_id,lcasgndtls_id,prj_dispatch_id,PO_uniq_id,
                             po_num,invoice_number,invcdt,invcamnt,reqamnt,totl_amt_discunt,
                             po_amnt,Lc_amnt,inprocess_amnt,paid_amnt,blnc_amnt,
                             po_inprc_amnt,po_paid_amnt,po_blnc_amnt,trade_inprcs,trade_paid,inv_req_amnt,currency, rate, total_po_balance_invoice)
                            VALUES
                            ('$last_insert','$lcasgndtls_id','$prj_dispatch_id','$PO_uniq_id',
                             '$po_num','$invoice_number','$invcdt','$invcamnt','$reqamnt','$totl_amt_discunt',
                             '$po_amnt','$Lc_amnt',
                             '$invc_inPrcss','$invc_Paid_amnt','$invc_blnc_amnt',
                             '$po_in_process_amnt','$po_paid_amnt','$po_balance_amnt','$trade_inPrcs_amnt','$trade_paid_amnt',$inv_req_amnt,'$currency','$rate','$inv_total_po_balance')
                        ");

                    if (!$res) {
                        throw new Exception(mysqli_error($con));
                    }

                    mysqli_query($con, "INSERT INTO fin_lc_rxil_report
                            (discounting_id,type,trader,inv_no,inv_dt,inv_id,org_id,sup_id,
                             po_no,po_id,po_amnt,invc_amnt,trd_lc_amnt,inprcs_amnt,
                             paid_amnt,pndg_amnt,raisd_amnt,balance_amnt,
                             po_inprcs,po_paid,po_blnc,status,currency, rate, total_po_balance_invoice)
                            VALUES
                            ('$last_insert','2','LC','$invoice_number','$invcdt','$invc_id',
                             '$org_id','$suplr_id','$po_num','$po_id',
                             '$po_amnt','$invcamnt','$Lc_amnt',
                             '$invc_inPrcss','$invc_Paid_amnt','0.00','$reqamnt',
                             '$invoice_balance',
                             '$po_in_process_amnt','$po_paid_amnt','$po_balance_amnt','1','$currency','$rate','$inv_total_po_balance')
                        ");
                }
            }
        }

        /* ================= ATTACHMENTS ================= */

        foreach ($_POST['type_mst'] as $k => $type_mst) {

            $newFileName = '';
            if (!empty($_FILES['atach_img']['name'][$k])) {
                $ext = pathinfo($_FILES['atach_img']['name'][$k], PATHINFO_EXTENSION);
                $newFileName = uniqid('img_') . '.' . $ext;
                move_uploaded_file(
                    $_FILES['atach_img']['tmp_name'][$k],
                    'uploads/mstr_typAtch/' . $newFileName
                );
            }

            mysqli_query($con, "
                    INSERT INTO fin_lc_discunt_attach
                    (lc_discunt_id,type_mst,atach_img)
                    VALUES ('$last_insert','$type_mst','$newFileName')
                ");
        }

        /* ================= HISTORY ================= */

        mysqli_query($con, "
                INSERT INTO fin_lc_discunt_history
                (lc_discunt_id,status,approve_by,msg,remark,apvl_stage,ip_address,approve_dt,group_id)
                VALUES
                ('$last_insert','$aproval_status','$sessionid','$msg','$remark',
                 '$stage_no','$ip_address','$present_date','1')
            ");

        $module = "Finance";
        $sub_module = "LC Processing";
        $sub_sub_module = "LC Discounting";
        $sub_sub_sub_module = "LC Discounting All";
        $sts_dtls = "Raised"; // put action status details 
        $module_dtls = "finance/LC_Processing/lc_discount/view_lc_discount.php?id=" . $last_insert;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_sub_module);

        mysqli_commit($con);
        echo "<script>alert('LC Discounting Created Successfully');location.href='lc_discunt_req.php';</script>";
    } catch (Exception $e) {

        mysqli_rollback($con);
        echo "<script>alert('Error: " . $e->getMessage() . "');location.href='lc_discunt_req.php';</script>";
    }
}

//////////////update query/////////////////
if (isset($_POST['update'])) {
    //echo "<pre>";print_r($_POST); echo "</pre>"; exit();
    $id = $_GET['id'];
    /* $prj_id = mysqli_real_escape_string($con,$_POST['prj_id']);
        $boe_no = mysqli_real_escape_string($con,$_POST['boe_no']);
        $boe_dt = DateTime::createFromFormat('d/m/Y', $_POST['boe_dt']);
        $boe_date = $boe_dt->format('Y-m-d');
        $msg = mysqli_real_escape_string($con,$_POST['msg']); */

    $lcreqID = mysqli_real_escape_string($con, $_POST['lcreqID']);
    $lc_no_id = mysqli_real_escape_string($con, $_POST['lc_no']);
    $lc_dt = mysqli_real_escape_string($con, $_POST['lc_dt']);
    $lc_amnt = mysqli_real_escape_string($con, $_POST['lc_amnt']);
    $org_id = mysqli_real_escape_string($con, $_POST['org_id']);
    $prj_id = mysqli_real_escape_string($con, $_POST['prj_id']);
    $subprj_id = mysqli_real_escape_string($con, $_POST['subprj_id']);
    $suplr_id = mysqli_real_escape_string($con, $_POST['suplr_id']);
    $discunt_bnk_id = mysqli_real_escape_string($con, $_POST['discunt_bnk_id']);
    $boe_no = mysqli_real_escape_string($con, $_POST['boe_no']);
    //$boe_dt = mysqli_real_escape_string($con,$_POST['boe_dt']);
    $boe_dt = DateTime::createFromFormat('d/m/Y', $_POST['boe_dt']);
    $boe_date = $boe_dt->format('Y-m-d');
    $msg = mysqli_real_escape_string($con, $_POST['msg']);
    $totl_amt_discunt = mysqli_real_escape_string($con, $_POST['totl_amt_discunt']);

    $status = 1;
    $aproval_status = 0;
    $approved_by = 0;
    $stage_no = 0;
    $message_his = "LC Discount Request Update Successfully";
    $remark = 'Updated';

    $updt_dtls = mysqli_query($con, "UPDATE `fin_lc_discunt` SET `boe_no`='$boe_no',`boe_dt`='$boe_date',`msg`='$msg',`status`='$status',`created_by`='$sessionid',`created_dt`='$present_date',`aproval_status`='$aproval_status',`stage_no`='$stage_no',`approved_by`='$approved_by' WHERE `id`='$id' ");
    if ($updt_dtls) {
        $delet_qury = mysqli_query($con, "DELETE FROM `fin_lc_discunt_attach` WHERE `lc_discunt_id`='$id'");
        $total_mstTyp = count($_POST["type_mst"]);
        for ($k = 0; $k < $total_mstTyp; $k++) {
            $type_mst = mysqli_real_escape_string($con, $_POST['type_mst'][$k]);

            try {
                if (!empty($_FILES['atach_img']['name'][$k])) {
                    $atch_img_ext = pathinfo($_FILES['atach_img']['name'][$k], PATHINFO_EXTENSION); // Get file extension

                    $unique_code = uniqid('img_', true); // Generate a unique filename
                    $newFileName = $unique_code . '.' . $atch_img_ext; // Create the filename

                    $uploadDir = 'uploads/mstr_typAtch/'; // Folder path
                    $output_path = $uploadDir . $newFileName; // Full path to save

                    // Process and compress the image
                    $compressedImage = compressAndMoveImage($_FILES["atach_img"]["tmp_name"][$k], $output_path);

                    if (!$compressedImage) {
                        throw new Exception("Image compression failed.");
                    }
                } else {
                    //$newFileName = ''; // No file uploaded
                    if (!empty($_POST['existing_img'][$k])) {
                        $newFileName = $_POST['existing_img'][$k];

                        // Check if the file exists in uploads/mstr_typAtch/, if not, try to copy from original location
                        $uploadDir = 'uploads/mstr_typAtch/';
                        $destinationPath = $uploadDir . $newFileName;

                        // Assuming original image path is the same as what's stored in DB or $_POST['existing_img']
                        $sourcePath = $newFileName;

                        if (!file_exists($destinationPath) && file_exists($sourcePath)) {
                            // Copy the file to the upload directory
                            copy($sourcePath, $destinationPath);
                        }
                    } else {
                        $newFileName = ''; // nothing to insert
                    }
                }

                // Insert only the image filename (not the full path) into the database
                $insrt_3 = mysqli_query($con, "INSERT INTO fin_lc_discunt_attach(lc_discunt_id, type_mst, atach_img) 
                                                    VALUES ('$id','$type_mst','$newFileName')");

                if (!$insrt_3) {
                    throw new Exception("Database insert failed: " . mysqli_error($con));
                }
            } catch (Exception $e) {
                echo "Error: " . $e->getMessage();
            }
        }
    }
    $expnmsg_sql =  "UPDATE fin_lc_discunt_history SET status ='94'  WHERE lc_discunt_id = '" . $id . "'";
    $sql_query5 = mysqli_query($con, $expnmsg_sql);
    $sql3 = mysqli_query($con, "INSERT INTO fin_lc_discunt_history (`lc_discunt_id`, `status`, `approve_by`, `msg`, `remark`, `apvl_stage`, `ip_address`,`approve_dt`, `group_id`) VALUES ('$id','$aproval_status','$sessionid','$msg','$remark','$stage_no','$ip_address','$present_date','1')");

    if ($insrt_3) {
        //$msg="Procurement request updated successfully";
        //- notification --//
        $status_type = "Updated";

        $sql_fetch = mysqli_query($con, "SELECT x.lcd_uniqueId,x.`aproval_status`,x.`stage_no`,y.lcnum FROM `fin_lc_discunt` x LEFT JOIN `fin_lce` y ON x.`lc_no_id`=y.id WHERE x.`status`='1' AND x.`id` = '$id'");
        $fetch = mysqli_fetch_object($sql_fetch);
        $lcd_uniqueId = $fetch->lcd_uniqueId;
        $status_apvl = $fetch->aproval_status;
        $stage_no1 = $fetch->stage_no;
        $lc_number = $fetch->lcnum;

        $histrytable       = "fin_lc_discunt_history"; //- history table 
        $history_fornid    = "lc_discunt_id";
        $histry_act_status = 'status'; //= history table where aproval_status status store
        $stagenocol        = "apvl_stage"; //- history table stage no
        $histry_apvlid     = "approve_by"; //= history table aproval_status by id

        $employeeid = getapprover($con, $menuid, $stage_no, $aproval_status, $prj_id, $subprj_id, $deptid, $totl_amt_discunt, $sessionid, $histrytable, $history_fornid, $id, $histry_act_status, $stagenocol, $histry_apvlid, $org_id);

        $approver_ids = explode(',', $employeeid);

        $notificationmsg = "LC Discounting Number- " . $lcd_uniqueId . " and Amount " . $totl_amt_discunt . " is  Updated By " . $empName . " and is Pending for Approval from your Side";


        foreach ($approver_ids as $approver_id) {
            saveNotice($con, $id, "LC Discounting Request", "", $menulink_url, "", $notificationmsg, $approver_id, $sessionid, $present_date);
        }
        //-- notification --/
        $module = "Finance";
        $sub_module = "LC Processing";
        $sub_sub_module = "LC Discounting";
        $sub_sub_sub_module = "LC Discounting All";
        $sts_dtls = "Update"; // put action status details 
        $module_dtls = "finance/LC_Processing/lc_discount/view_lc_discount.php?id=" . $id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_sub_module);

        echo "<script>alert('LC Discounting Updated successfully.');window.location.replace('lc_discunt_req.php');</script>";
    } else {
        echo "<script>alert('LC Discounting Updated Unsuccessfully.');window.location.replace('add_lc_discunt.php?id=$id');</script>";
    }
}

?>
<?php
//////////////////Retrive all data /////////////////
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $data = mysqli_query($con, "SELECT x.*,p.pname,o.`organisation`, z.`account_no`, z.`fin_bankacc_id`, a.`bank_nbfc_id`,a.`fin_inst_type`, b.`supplier_name`,m.fullname FROM `fin_lc_discunt` x
            INNER JOIN `fin_lce` y ON x.`lc_no_id`=y.`id`
            LEFT JOIN `fin_lcr` Lcr ON x.`lcreqID`=Lcr.`id`
            LEFT JOIN `prj_organisation` o ON x.`org_id`=o.`id`
            LEFT JOIN `prj_project` p ON x.`prj_id`=p.`id`
            LEFT JOIN `lclimitentry_type` z ON (y.`issuebank`=z.`fin_lclimit_id` AND y.`limits_type`=z.`limits`)
            LEFT JOIN `fin_loan_sanction` a ON z.`sanc_id_name`= a.`sanc_id`
            LEFT JOIN `prj_supplier` b ON x.`suplr_id`=b.`id`
            LEFT JOIN `mstr_emp` m ON x.`created_by`=m.`id`
            WHERE x.`status`='1' AND x.id='$id'");
    $fetch = mysqli_fetch_object($data);
    $lcreqID = ($fetch->lcreqID != '') ? $fetch->lcreqID : '';
    // organization
    $org_nm = $fetch->organisation;
    $org_id = $fetch->org_id;
    //-project name
    $prj_nm = $fetch->pname;
    $prj_id = $fetch->prj_id;
    //-lc amount and lc date 
    $lc_dt = $fetch->lc_dt;
    $lc_amnt = $fetch->lc_amnt;
    //- suplire name 
    $supplier_name = $fetch->supplier_name;
    $purpose = $fetch->purpose;
    $purpose_id = $fetch->partyType;
    $suplr_id = $fetch->suplr_id;
    //-bank name and id 
    $discunt_bnk_id = $fetch->discunt_bnk_id;
    if ($fetch->fin_inst_type == 'NBFC/Others') {
        $nbfcqr = mysqli_query($con, "SELECT nbfcname FROM `fin_nbfc` WHERE `id`=" . $fetch->bank_nbfc_id . " AND `status`='1'");
        $gtnbfc = mysqli_fetch_object($nbfcqr);
        $bank_nm = $gtnbfc->nbfcname;
    }
    if ($fetch->fin_inst_type == 'Bank') {
        $bnknameqry = mysqli_query($con, "SELECT bankname FROM `fin_bankname` WHERE `id`=" . $fetch->bank_nbfc_id);
        $getbnkname = mysqli_fetch_object($bnknameqry);
        $bank_nm = $getbnkname->bankname;
    }
    //- boe no and boe date 
    $boe_no = $fetch->boe_no;
    $boe_dt = date('d/m/Y', strtotime($fetch->boe_dt));
    $msg = $fetch->msg;
}
?>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h5 class="alert-success text-center" style="padding:10px;"><b style="text-size: 30px"> <?php if (isset($_GET['id'])) {
                                                                                                            echo "Update LC Discounting Request ";
                                                                                                        } else {
                                                                                                            echo "Add LC Discounting Request ";
                                                                                                        } ?> </b>
                    <span class="pull-right list_icon">
                        <a href="#" onclick="javascript:location.href ='lc_discunt_req.php'"><i class="fa-2x fa-duotone fa-square-left"></i></a>
                    </span>

                </h5>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-body p-1">
                        <span>
                            <?php //if(isset($msg)) { echo "<i style=color:#33D15B; text-align:center;>".$msg."</i>"; } 
                            ?>
                            <?php //if(isset($msgel)) { echo "<i style=color:#D71313;>".$msgel."</i>"; } 
                            ?>
                            <span class="pull-right" style="margin-right: 5px;">
                                <a href="processGuide.php" target="_blank" class="btn btn-primary process-btn">
                                    Instructions
                                </a>
                            </span>
                        </span>
                        <br><br>
                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" onsubmit="return valid();">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="lc_no">LC Entry Number</label>
                                        <select name="lc_no" id="lc_no" class="form-control select2 " onchange="loadLC_asignData();" <?php echo $id ? 'disabled' : ''; ?>>
                                            <option value=''>--LC Number--</option>
                                            <?php
                                            $lcno = mysqli_query($con, "SELECT id,lcnum FROM `fin_lce` WHERE status='1' AND aprv_status='2' ");
                                            if ($lcno->num_rows > 0) {
                                                while ($ftch_lcno = mysqli_fetch_object($lcno)) {
                                                    $idds = $ftch_lcno->id;
                                                    $lcnum = $ftch_lcno->lcnum;
                                                    if (isset($_GET['id'])) {
                                                        $selected = ($idds == $fetch->lc_no_id) ? 'selected' : '';
                                                    } else {
                                                        $selected = '';
                                                    }
                                            ?>
                                                    <option value="<?php echo $idds; ?>" <?php echo $selected; ?>><?php echo $lcnum; ?></option>
                                            <?php
                                                }
                                            } else {
                                                echo "<option value=''>Data Not Available</option>";
                                            }
                                            ?>
                                        </select>
                                        <input type="hidden" name="lcreqID" id="lcreqID" class="form-control" value="<?php echo $lcreqID; ?>">
                                        <input type="hidden" name="lcdiscID" id="lcdiscID" class="form-control" value="<?php echo $_GET['id']; ?>">
                                    </div>
                                    <div class="col-lg-12">
                                        <h5 class="errordiv_lcid " id="errstr_lcid" style="color:red;text-align:center;"></h5>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="lc_dt">LC Entry Date</label>
                                        <input type="text" name="lc_dt" id="lc_dt" class="form-control" placeholder="Enter LC Date" readonly value="<?php echo $lc_dt; ?>">
                                    </div>
                                    <div class="col-lg-12">
                                        <h5 class="errordiv_lcdt " id="errstr_lcdt" style="color:red;text-align:center;"></h5>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="lc_amnt">LC Entry Amount</label>
                                        <input type="text" name="lc_amnt" id="lc_amnt" class="form-control" placeholder="Enter LC Amount" readonly value="<?php echo $lc_amnt; ?>">
                                    </div>
                                    <div class="col-lg-12">
                                        <h5 class="errordiv_lcamnt " id="errstr_lcamnt" style="color:red;text-align:center;"></h5>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="org">Organisation</label>
                                        <input type="text" name="org" id="org" class="form-control" placeholder="Enter Organisation" readonly value="<?php echo $org_nm; ?>">
                                        <input type="hidden" name="org_id" id="org_id" class="form-control" placeholder="Enter Organisation id" value="<?php echo $org_id; ?>">
                                    </div>
                                    <div class="col-lg-12">
                                        <h5 class="errordiv_org " id="errstr_org" style="color:red;text-align:center;"></h5>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="purpose">Purpose</label>
                                        <input type="text" name="purpose" id="purpose" class="form-control" placeholder="Enter purpose Name" readonly value="<?php echo $purpose; ?>">
                                        <input type="hidden" name="purpose_value" id="purpose_id" class="form-control" placeholder="Enter purpose ID" readonly value="<?php echo $purpose_id; ?>">
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="suplr_nm">Party Name</label>
                                        <input type="text" name="suplr_nm" id="suplr_nm" class="form-control" placeholder="Enter Supplier Name" readonly value="<?php echo $supplier_name; ?>">

                                        <input type="hidden" name="suplr_id" id="suplr_id" class="form-control" placeholder="Enter Supplier id" value="<?php echo $suplr_id; ?>">
                                    </div>
                                    <div class="col-lg-12">
                                        <h5 class="errordiv_prjid " id="errstr_prjid" style="color:red;text-align:center;"></h5>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="crlim">Party Credit Limit</label>
                                        <div class="input-group">
                                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                            <input type="text" class="form-control" name="crlim" id="crlim" value="<?php if (isset($_GET['prid'])) {
                                                                                                                        echo $srow->crlim;
                                                                                                                    } ?>" placeholder="0.00" autocomplete="off" readonly data-toggle="modal" data-target="#myModal2" onclick="smartCreditLimit(1, 'suplrCreditLimit_dtls')"
                                                <input type="hidden" class="form-control" name="Suplrcrlim" id="Suplrcrlim" value="<?php if (isset($_GET['prid'])) {
                                                                                                                                        echo $srow->crlim;
                                                                                                                                    } ?>" placeholder="0.00" autocomplete="off" readonly>
                                            <input type="hidden" class="form-control" name="suplr_ovralid" id="suplr_ovralid" readonly>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="dcbal">Party Debit/Credit Balance</label>
                                        <div class="input-group">
                                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                            <input type="text" class="form-control" name="dcbal" id="dcbal" value="<?php if (isset($_GET['prid'])) {
                                                                                                                        echo $srow->dcbal;
                                                                                                                    } ?>" data-toggle="modal" data-target="#myModal" placeholder="0.00" autocomplete="off" readonly onclick="smartLedger()">
                                            <input type="hidden" class="form-control" name="suplr_dcbal" id="suplr_dcbal" value="<?php if (isset($_GET['prid'])) {
                                                                                                                                        echo $srow->dcbal;
                                                                                                                                    } ?>" placeholder="0.00" autocomplete="off" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="inprocessAmntS">Party Inprocess Amount</label>
                                        <div class="input-group">
                                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                            <input type="text" class="form-control" name="inprocessAmntS" id="inprocessAmntS" onclick="smartInprocess(3, 'detailsView')" data-toggle="modal" data-target="#myModal2" placeholder="0.00" autocomplete="off" readonly>
                                            <input type="hidden" class="form-control" name="pendingtoAsign" id="pendingtoAsign" placeholder="approved but not paied" readonly>
                                            <input type="hidden" class="form-control" name="pendingtoApprove" id="pendingtoApprove" placeholder="Raised  but not approved" readonly>
                                            <input type="hidden" name="bankimport" id="bankimport" value="" class="form-control">
                                            <input type="hidden" name="inpamS" id="inpamS" value="" class="form-control">
                                            <input type="hidden" name="adjPen" id="adjPen" value="" class="form-control">
                                            <input type="hidden" name="jrnlExpPen" id="jrnlExpPen" value="" class="form-control">
                                            <input type="hidden" name="DirDbPen" id="DirDbPen" value="" class="form-control">
                                            <input type="hidden" name="chqReqapvednotcncl" id="chqReqapvednotcncl" value="" class="form-control">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="balnceAmntSuplr">Party Balance</label>
                                        <div class="input-group">
                                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                            <input type="text" class="form-control" name="balnceAmntSuplr" id="balnceAmntSuplr" value="<?php //if(isset($_GET['prid'])) { echo $srow->dcbal; } 
                                                                                                                                        ?>" placeholder="0.00" autocomplete="off" readonly>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" style="padding-top: 27px;">
                                    <label for="note" style="color:red"> ** Note :</label>
                                    <label for=""> Party Balance = </label> <label style="color:darkred"> ( </label> <label style="color: #1cbb0e;"> ( </label> Party_Credit_Limit <label style="color:red"> + </label> Dr/Cr_Balance <label style="color: #1cbb0e;"> ) </label> <label style="color:red"> - </label> <label style="color: #1cbb0e;"> ( </label> Party_inprocess_Amount <label style="color: #1cbb0e;"> ) </label> <label style="color:darkred"> ) </label>
                                </div>
                            </div>

                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="prj_nm">Project Name</label>
                                        <input type="text" name="prj_nm" id="prj_nm" class="form-control" placeholder="Enter Project Name" readonly value="<?php echo $prj_nm; ?>">
                                        <input type="hidden" name="prj_id" id="prj_id" class="form-control" placeholder="Enter Project id" value="<?php echo $prj_id; ?>">
                                    </div>
                                    <div class="col-lg-12">
                                        <h5 class="errordiv_prjid " id="errstr_prjid" style="color:red;text-align:center;"></h5>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="subprj_nm">Sub Project Name</label>
                                        <input type="text" name="subprj_nm" id="subprj_nm" class="form-control" placeholder="Enter Sub Project Name" readonly>
                                        <input type="hidden" name="subprj_id" id="subprj_id" class="form-control" placeholder="Enter Sub Project id">
                                    </div>
                                </div>

                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="totvendorpaid">Project Value </label>
                                        <div class="input-group">
                                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                            <input type="text" class="form-control" name="subprj_value" id="subprj_value" placeholder="0.00" readonly>
                                        </div>
                                        <div class="col-md-12" id="errorsubprjVal" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 10px;" id="subprjValmmsg"></strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <label for="prjnm">Project Credit Limit <span class="field_mandatory">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                        <input type="text" class="form-control pointer-cursor" name="SprjCrL" id="SprjCrL" onclick="extractDetails('creditLimitview', 'SubPrjCrlView')" data-toggle="modal" data-target="#myModal2" readonly>
                                        <input type="hidden" class="form-control" name="SprjCrLId" id="SprjCrLId" readonly>
                                        <div class="col-md-12" id="errorprjcrl" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 10px;" id="prjcrlmsg"></strong>
                                        </div>
                                    </div>
                                </div>


                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="totvendorpaid">Project Debit/Credit Balance </label>
                                        <div class="input-group">
                                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                            <input type="text" class="form-control pointer-cursor" name="sprjDRCRbalance_sw" id="sprjDRCRbalance_sw" onclick="extractDetails('', 'sprjDRCRDtlsview')" data-toggle="modal" data-target="#myModal2" readonly>
                                            <input type="hidden" class="form-control" name="sprjDRCRbalance" id="sprjDRCRbalance" readonly> <!----Subproject wise total Collection Amount--->
                                            <input type="hidden" class="form-control" name="sprjOveralCollection" id="sprjOveralCollection" readonly> <!----Subproject wise total Collection Amount--->
                                            <input type="hidden" class="form-control" name="sprjOveralPaidAmount" id="sprjOveralPaidAmount" readonly> <!---- Subproject Wise total paid Amount ='2' --->
                                        </div>
                                        <div class="col-md-12" id="errorsubprjValInc" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 10px;" id="subprjIncValmmsg"></strong>
                                        </div>
                                    </div>
                                </div>

                                <!--  -->
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <label for="prjnm">Project Inprocess Amount<span class="field_mandatory">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                        <input type="text" class="form-control pointer-cursor" name="totInprcesAmntSubprjwise" id="totInprcesAmntSubprjwise" onclick="extractDetails('', 'sprjDtlsview')" data-toggle="modal" data-target="#myModal2" readonly>
                                        <input type="hidden" class="form-control" name="totPenPayreqSubprjWise" id="totPenPayreqSubprjWise" readonly> <!----Payment Request Pending Sub-project Wise--->
                                        <input type="hidden" class="form-control" name="totPenPayAsignSubprjWise" id="totPenPayAsignSubprjWise" readonly> <!----Payment Request Approve but not Asssign--->
                                        <input type="hidden" class="form-control" name="totPenBankImpSubprjWise" id="totPenBankImpSubprjWise" readonly> <!----Payment Request Approve but not Asssign--->
                                        <input type="hidden" class="form-control" name="H_PendingChequeEntry" id="H_PendingChequeEntry" readonly> <!----Cheque Entry Pending Project  Wise //Newly did 16-04-2026--->
                                        <input type="hidden" class="form-control" name="I_ApprovedChequeEntryNotIssued" id="I_ApprovedChequeEntryNotIssued" readonly> <!----Cheque Entry aprpoved but not Issued Project  Wise //Newly did 16-04-2026--->
                                        <div class="col-md-12" id="errorprjInpAmnt" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 10px;" id="prjInpAmntmsg"></strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <label for="sprjnmb">Project Balance <span class="field_mandatory">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                        <input type="hidden" class="form-control" name="subprj_Incvalue" id="subprj_Incvalue" placeholder="0.00" readonly>
                                        <input type="text" class="form-control" name="subprj_Incvalue_SW" id="subprj_Incvalue_SW" placeholder="0.00" readonly>
                                        <div class="col-md-12" id="errorsprjBamount" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 10px;" id="sprjBamountmsg"></strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="discunt_bnk">Discount from Bank</label>
                                        <input type="text" name="discunt_bnk" id="discunt_bnk" class="form-control" placeholder="Discount from Bank" readonly value="<?php echo $bank_nm; ?>">
                                        <input type="hidden" name="discunt_bnk_id" id="discunt_bnk_id" class="form-control" placeholder="Discount from Bank id" value="<?php echo $discunt_bnk_id; ?>">
                                    </div>
                                    <div class="col-lg-12">
                                        <h5 class="errordiv_discbnk" id="errstr_discbnk" style="color:red;text-align:center;"></h5>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 mb-2" style="padding: 10px;">
                                    <label for="note" style="color:red"> ** Note :</label>
                                    <label for=""> Project Balance = </label> <label style="color:darkred"> ( </label> <label style="color: #1cbb0e;"> ( </label> Project_Credit_Limit <label style="color:red"> + </label> Project Dr/Cr_Balance <label style="color: #1cbb0e;"> ) </label> <label style="color:red"> - </label> <label style="color: #1cbb0e;"> ( </label> Project_inprocess_Amount <label style="color: #1cbb0e;"> ) </label> <label style="color:darkred"> ) </label>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 mb-2" style="padding: 10px;">
                                    <label for="note" style="color:red"> ** Note :</label>
                                    <label for=""> Invoice Balance = </label> <label style="color:darkred"> ( </label> Invoice Amount <label style="color:red"> - </label> <label style="color: #1cbb0e;"> ( </label> LC Inprocess Amount <label style="color:red"> + </label> LC paid Amount <label style="color:red"> + </label> Trade Inprocess Amount <label style="color:red"> + </label> Trade paid Amount <label style="color: #1cbb0e;"> ) </label> <label style="color:darkred"> ) </label>
                                </div>
         
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">



                            </div>

                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="<?php if (isset($_GET['id'])) {
                                                                                            echo '';
                                                                                        } else {
                                                                                            echo 'orderdtls';
                                                                                        } ?>">
                                <?php
                                if (isset($_GET['id'])) {
                                ?>

                                    <!-- =====================  TABLE  ===================== -->
                                    <div class="col-lg-12 col-md-6 col-sm-6 col-xs-12">
                                        <table class="table table-bordered">
                                            <thead class="thead-dark">
                                                <tr>
                                                    <th style="text-align:center;">S.NO.</th>
                                                    <th style="text-align:center;">Invoice Number</th>
                                                    <th style="text-align:center;">Invoice Date</th>
                                                    <th style="text-align:center;">Invoice Amount</th>
                                                    <th style="text-align:center;">LC Inprocess Amount</th>
                                                    <th style="text-align:center;">LC Paid Amount</th>
                                                    <th style="text-align:center;">Trade Inprocess Amount</th>
                                                    <th style="text-align:center;">Trade Paid Amount</th>
                                                    <th style="text-align:center;">Invoice Balance Amount</th>
                                                    <th style="text-align:center;">Total PO Balance Amount</th> <!---rani --->
                                                    <th style="text-align:center;">Request Amount</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $ttlpramnt = 0;
                                                $sqlquery  = mysqli_query(
                                                    $con, "SELECT 
                                                        d.*,l.total_po_balance
                                                    FROM `fin_lc_discunt_invcdtls` d
                                                    LEFT JOIN `fin_lc_discunt` l ON d.`lc_discunt_id` = l.`id`
                                                    WHERE d.`lc_discunt_id` = '$id'
                                                    ORDER BY d.`id` ASC");

                                                if (mysqli_num_rows($sqlquery) > 0):
                                                    $i = 0;
                                                    while ($data = mysqli_fetch_object($sqlquery)):

                                                        $inv_id         = $data->invc_id;          // saved invoice id
                                                        $lcasgndtls_id  = $data->lcasgndtls_id;
                                                        $po_uniq_id     = $data->PO_uniq_id;
                                                        $prj_dispatch_id = $data->prj_dispatch_id;
                                                        $inprocess_amnt = $data->prj_dispatch_id;

                                                ?>
                                                        <tr>
                                                            <!-- CHECKBOX -->
                                                            <td style="color:blue;" align="center">
                                                                <input type="checkbox"
                                                                    class="check_inv"
                                                                    name="check_inv<?php echo $inv_id; ?>[]"
                                                                    <?php echo ($data->reqamnt > 0) ? 'checked' : ''; ?> readonly>
                                                            </td>

                                                            <!-- INVOICE NUMBER (hidden IDs) -->
                                                            <td style="color:blue;" align="center">
                                                                <input type="hidden" name="lcasgndtls_id<?php echo $inv_id; ?>"
                                                                    id="lcasgndtls_id_<?php echo $i; ?>"
                                                                    value="<?php echo $lcasgndtls_id; ?>">
                                                                <input type="hidden" name="invc_id<?php echo $inv_id; ?>"
                                                                    id="invc_id_id_<?php echo $i; ?>"
                                                                    value="<?php echo $inv_id; ?>">
                                                                <input type="text" class="form-control"
                                                                    name="invoice_number<?php echo $inv_id; ?>"
                                                                    id="invoice_number_<?php echo $i; ?>"
                                                                    value="<?php echo htmlspecialchars($data->invoice_number); ?>"
                                                                    readonly>
                                                            </td>
                                                            <!-- INVOICE DATE -->
                                                            <td>
                                                                <input type="text" class="form-control" name="invcdt<?php echo $inv_id; ?>"
                                                                    id="invcdt_<?php echo $i; ?>" value="<?php echo htmlspecialchars($data->invcdt); ?>"
                                                                    readonly>
                                                            </td>
                                                            <!-- INVOICE AMOUNT -->
                                                            <td>
                                                                <input type="text" class="form-control invcamount" name="invcamnt<?php echo $inv_id; ?>" id="invcamnt_<?php echo $i; ?>" value="<?php echo $data->invcamnt; ?>" readonly>
                                                            </td>
                                                            <!-- LC IN-PROCESS -->
                                                            <td>
                                                                <input type="text" class="form-control inprocess" id="inprocess_amnt_<?php echo $i; ?>" name="inprocess_amnt<?php echo $inv_id; ?>"
                                                                    value="<?php echo $data->inprocess_amnt; ?>"readonly>
                                                            </td>
                                                            <!-- LC PAID -->
                                                            <td>
                                                                <input type="text" class="form-control paid" id="paid_amnt_<?php echo $i; ?>"
                                                                    name="paid_amnt<?php echo $inv_id; ?>" value="<?php echo  $data->paid_amnt; ?>"
                                                                    readonly>
                                                            </td>

                                                            <!-- TRADE IN-PROCESS -->
                                                            <td>
                                                                <input type="text" class="form-control trade_inprocess" id="trade_inprocess_amnt_<?php echo $i; ?>" name="trade_inprocess_amnt<?php echo $inv_id; ?>"
                                                                    value="<?php echo $data->trade_inprcs; ?>" readonly>
                                                            </td>
                                                            <!-- TRADE PAID -->
                                                            <td>
                                                                <input type="text" class="form-control trade_paid"
                                                                    id="trade_paid_amnt_<?php echo $i; ?>"
                                                                    name="trade_paid_amnt<?php echo $inv_id; ?>"
                                                                    value="<?php echo $data->trade_paid; ?>"
                                                                    readonly>
                                                            </td>
                                                            <!-- BALANCE (calculated by JS on load) -->
                                                            <td>
                                                                <input type="text" class="form-control blnc" id="blnc_amnt_<?php echo $i; ?>" name="blnc_amnt<?php echo $data->blnc_amnt; ?>" value="0.00" readonly>
                                                            </td>
                                                            <!----rani----->
                                                            <td>
                                                                <input type="text" class="form-control po_total_balance" id="po_total_balance_<?php echo $i; ?>" name="po_total_balance<?php echo $inv_id; ?>"  value="<?php echo htmlspecialchars($data->total_po_balance ?? '0.00'); ?>" readonly>
                                                            </td>
                                                            <!-- REQUEST AMOUNT – click opens PO modal -->
                                                            <td>
                                                                <input type="hidden" name="prj_dispatch_id<?php echo $inv_id; ?>"
                                                                    value="<?php echo $prj_dispatch_id; ?>">
                                                                <input type="hidden" name="PO_uniq_id<?php echo $inv_id; ?>"
                                                                    value="<?php echo $po_uniq_id; ?>">

                                                                <input type="text"
                                                                    class="form-control reqamount"
                                                                    id="reqamnt_<?php echo $i; ?>"
                                                                    name="reqamnt<?php echo $inv_id; ?>"
                                                                    value="<?php echo $data->inv_req_amnt; ?>"
                                                                    data-invoice-id="<?php echo $inv_id; ?>"
                                                                    onclick="openPoModal(<?php echo $i; ?>,
                                                                                       '<?php echo $po_uniq_id; ?>',
                                                                                       '<?php echo $prj_dispatch_id; ?>',
                                                                                       '<?php echo $inv_id; ?>','<?php echo $_GET['id']; ?>')"
                                                                    placeholder="Click Here"
                                                                    style="border-color:blue;"
                                                                    readonly>

                                                                <!-- Hidden container for submitted PO details -->
                                                                <div id="po_details_container_<?php echo $inv_id; ?>">
                                                                    <?php
                                                                    $saved_po = mysqli_query(
                                                                        $con,
                                                                        "SELECT * FROM `fin_lc_discunt_invcdtls`
                                                                  WHERE `lc_discunt_id` = '$id'
                                                                    
                                                                  ORDER BY `id` ASC"
                                                                    );
                                                                    $pi = 0;
                                                                    while ($sp = mysqli_fetch_object($saved_po)):
                                                                    ?>
                                                                        <input type="hidden" name="po_details[<?php echo $inv_id; ?>][<?php echo $pi; ?>][checked]" value="1">
                                                                        <input type="hidden" name="po_details[<?php echo $inv_id; ?>][<?php echo $pi; ?>][po_uniq_id]" value="<?php echo htmlspecialchars($sp->PO_uniq_id); ?>">
                                                                        <input type="hidden" name="po_details[<?php echo $inv_id; ?>][<?php echo $pi; ?>][po_no]" value="<?php echo htmlspecialchars($sp->po_num); ?>">
                                                                        <input type="hidden" name="po_details[<?php echo $inv_id; ?>][<?php echo $pi; ?>][po_amount]" value="<?php echo $sp->po_amnt; ?>">
                                                                        <input type="hidden" name="po_details[<?php echo $inv_id; ?>][<?php echo $pi; ?>][po_lc_amount]" value="<?php echo $sp->Lc_amnt; ?>">
                                                                        <input type="hidden" name="po_details[<?php echo $inv_id; ?>][<?php echo $pi; ?>][in_process]" value="<?php echo $sp->inprocess_amnt; ?>">
                                                                        <input type="hidden" name="po_details[<?php echo $inv_id; ?>][<?php echo $pi; ?>][paid]" value="<?php echo $sp->paid_amnt; ?>">
                                                                        <input type="hidden" name="po_details[<?php echo $inv_id; ?>][<?php echo $pi; ?>][balance]" value="<?php echo $sp->blnc_amnt; ?>">
                                                                        <input type="hidden" name="po_details[<?php echo $inv_id; ?>][<?php echo $pi; ?>][req_amount]" value="<?php echo $sp->reqamnt; ?>">
                                                                    <?php $pi++;
                                                                    endwhile; ?>
                                                                </div><!-- /po_details_container -->
                                                            </td>
                                                        </tr>
                                                <?php
                                                        $i++;
                                                    endwhile;
                                                endif;
                                                ?>
                                            </tbody>

                                            <tfoot>
                                                <tr>
                                                    <td style="color:blue;" align="center" colspan="10">
                                                        <label for="totl_amt_discunt">Total Amount to be discount :</label>
                                                    </td>
                                                    <td style="color:blue;" align="center">
                                                        <input type="text" class="form-control"
                                                            name="totl_amt_discunt"
                                                            id="totl_amt_discunt"
                                                            value="<?php echo number_format($ttlpramnt, 2); ?>"
                                                            placeholder="Total Amount to be discount Here"
                                                            readonly>
                                                    </td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>

                                    <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                        <h4 class="errordiv_checkbox" id="errstr_checkbox" style="color:red;text-align:center;"></h4>
                                    </div>

                                    <!-- =====================  PO MODAL  ===================== -->
                                    <div class="modal fade" id="poModal">
                                        <div class="modal-dialog modal-xl">
                                            <div class="modal-content" style="width:900px;">

                                                <div class="modal-header1">
                                                    <h5>Select JOBORDER / PO Amount</h5>
                                                    <button class="close" data-dismiss="modal">&times;</button>
                                                </div>

                                                <div class="modal-body1">
                                                    <table class="table table-bordered">
                                                        <thead>
                                                            <tr>
                                                                <th>Select</th>
                                                                <th>PO No</th>
                                                                <th>PO Amount</th>
                                                                <th>PO LC Amount</th>
                                                                <th>In Process</th>
                                                                <th>Paid</th>
                                                                <th>Balance</th>
                                                                <th>Currency</th>
                                                                <th>Rate</th>
                                                                <th>Request</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="poTableBody1"></tbody>
                                                        <tfoot>
                                                            <tr>
                                                                <td colspan="9" align="right"><b>Total</b></td>
                                                                <td>
                                                                    <input type="text" id="total_req_amount" class="form-control" readonly>
                                                                </td>
                                                            </tr>
                                                        </tfoot>
                                                    </table>
                                                </div>

                                            </div>
                                        </div>
                                    </div>


                                    <script>
                                        let activeRow = null;
                                        let activeInvoiceId = null;
                                        let invoicePoData = {}; // stores PO selections per invoice

                                        $(document).ready(function() {

                                            // Calculate balance for every row
                                            $('input[id^="invcamnt_"]').each(function() {
                                                let row = this.id.split('_')[1];
                                                calculateInvoiceBalance(row);
                                            });

                                            // Grand total from already-checked rows
                                            calculateDiscountTotal();

                                            // Checkbox change handler
                                            $('.check_inv').on('change', function() {
                                                let row = $(this).closest('tr').index();
                                                if ($(this).is(':checked')) {
                                                    if (!validateInvoiceRequest(row)) {
                                                        $(this).prop('checked', false);
                                                        return;
                                                    }
                                                }
                                                calculateDiscountTotal();
                                            });
                                        });

                                        function calculateInvoiceBalance(row) {
                                            let invoiceAmt = parseFloat($('#invcamnt_' + row).val()) || 0;
                                            let inProcess = parseFloat($('#inprocess_amnt_' + row).val()) || 0;
                                            let paid = parseFloat($('#paid_amnt_' + row).val()) || 0;
                                            let tradeInProc = parseFloat($('#trade_inprocess_amnt_' + row).val()) || 0;
                                            let tradePaid = parseFloat($('#trade_paid_amnt_' + row).val()) || 0;

                                            let balance = invoiceAmt - (inProcess + paid + tradeInProc + tradePaid);
                                            if (balance < 0) balance = 0;

                                            $('#blnc_amnt_' + row).val(balance.toFixed(2));
                                        }


                                        function calculateDiscountTotal() {
                                            let total = 0;
                                            $('.check_inv:checked').each(function() {
                                                total += parseFloat($(this).closest('tr').find('.reqamount').val()) || 0;
                                            });
                                            $('#totl_amt_discunt').val(total.toFixed(2));
                                        }

                                        /* alias used after applyPoAmount */
                                        function calculateGrandTotal() {
                                            calculateDiscountTotal();
                                        }


                                        function validateInvoiceRequest(row) {
                                            let reqAmt = parseFloat($('#reqamnt_' + row).val()) || 0;
                                            let balAmt = parseFloat($('#blnc_amnt_' + row).val()) || 0;

                                            if (reqAmt > balAmt) {
                                                $('#errstr_checkbox').text('Request amount cannot exceed invoice balance amount');
                                                $('#reqamnt_' + row).val('0.00');
                                                calculateGrandTotal();
                                                return false;
                                            }
                                            $('#errstr_checkbox').text('');
                                            return true;
                                        }

                                        function openPoModal(row, poUniqId, dispatchId, invoiceId, id) {

                                            activeRow = row;
                                            activeInvoiceId = invoiceId;

                                            let balance = parseFloat($('#blnc_amnt_' + row).val()) || 0;
                                            if (balance <= 0) {
                                                alert('No balance available for this invoice');
                                                return;
                                            }

                                            $('#poModal').modal('show');
                                            $('#poTableBody1').html('<tr><td colspan="8">Loading...</td></tr>');
                                            let purpose = $('#purpose').val();
                                            let ajaxUrl = (purpose === 'Supplier') ? 'po_details_ajax_edit.php' : 'joborder_details_ajax.php';
                                            $.post(ajaxUrl, {
                                                po_uniq_id: poUniqId,
                                                prj_dispatch_id: dispatchId,
                                                invoice_id: invoiceId,
                                                id: id
                                            }, function(html) {

                                                $('#poTableBody1').html(html);

                                                /* Restore previously applied PO values for this invoice */
                                                if (invoicePoData[invoiceId]) {
                                                    for (let r in invoicePoData[invoiceId]) {
                                                        let savedVal = invoicePoData[invoiceId][r];
                                                        let $chk = $('.po-check[data-row="' + r + '"]');
                                                        let $req = $('#po_reqamnt_' + r);

                                                        if (savedVal > 0) {
                                                            $chk.prop('checked', true);
                                                            $req.prop('readonly', false).val(savedVal);
                                                        }
                                                    }
                                                } else {

                                                    let savedPoNos = {};
                                                    $('#po_details_container_' + invoiceId)
                                                        .find('input[name*="[po_no]"]').each(function() {
                                                            // derive index from name  po_details[invId][idx][po_no]
                                                            let match = $(this).attr('name').match(/\[(\d+)\]\[po_no\]/);
                                                            if (match) {
                                                                let idx = match[1];
                                                                let poNo = $(this).val();
                                                                let reqVal = $('input[name="po_details[' + invoiceId + '][' + idx + '][req_amount]"]').val();
                                                                savedPoNos[poNo] = parseFloat(reqVal) || 0;
                                                            }
                                                        });

                                                    // Match modal rows by po_no input value
                                                    $('#poTableBody1 tr').each(function() {
                                                        let $tr = $(this);
                                                        let poNo = $tr.find('input[name*="[po_no]"]').val();
                                                        if (savedPoNos.hasOwnProperty(poNo) && savedPoNos[poNo] > 0) {
                                                            let row = $tr.data('row');
                                                            let rVal = savedPoNos[poNo];
                                                            $tr.find('.po-check').prop('checked', true);
                                                            $('#po_reqamnt_' + row).prop('readonly', false).val(rVal.toFixed(2));

                                                            if (!invoicePoData[invoiceId]) invoicePoData[invoiceId] = {};
                                                            invoicePoData[invoiceId][row] = rVal;
                                                        }
                                                    });
                                                }

                                                recalcModalTotal();
                                            });
                                        }

                                        function recalcModalTotal() {
                                            let total = 0;

                                            //rani
                                            if (!invoicePoData[activeInvoiceId]) invoicePoData[activeInvoiceId] = {};
                                            invoicePoData[activeInvoiceId] = {};

                                            $('.po-check:checked').each(function() {
                                                let row = $(this).data('row');
                                                let req = parseFloat($('#po_reqamnt_' + row).val()) || 0; 
                                                //rani
                                                let rate     = parseFloat($('#po_rate_'   + row).val()) || 0;
                                                let currency = ($('#po_currency_' + row).val() || '').trim().toUpperCase();

                                                invoicePoData[activeInvoiceId][row] = { req: req, rate: rate, currency: currency };
                                                 total += req;
                                            });
                                            $('#total_req_amount').val(total.toFixed(2));
                                            // also refresh footer total INR
                                        }

                                        $(document).on('keyup change', '.po-check, .po_reqamount', recalcModalTotal);

                                        function applyPoAmount() {

                                            let modalTotal = parseFloat($('#total_req_amount').val()) || 0;
                                            let invoiceBalance = parseFloat($('#blnc_amnt_' + activeRow).val()) || 0;

                                            if (modalTotal > invoiceBalance) {
                                                alert('PO Request amount cannot exceed Invoice Balance amount');
                                                return false;
                                            }

                                            $('#reqamnt_' + activeRow).val(modalTotal.toFixed(2));

                                            /* Rebuild hidden inputs for this invoice */
                                            $('#po_details_container_' + activeInvoiceId).empty();

                                            let poIndex = 0;
                                            $('.po-check:checked').each(function() {
                                                let row = $(this).data('row');
                                                let $tr = $(this).closest('tr');

                                                let po_uniq_id = $tr.find('input[name*="[po_uniq_id]"]').val();
                                                let po_no = $tr.find('input[name*="[po_no]"]').val();
                                                let po_amount = $tr.find('input[name*="[po_amount]"]').val();
                                                let po_lc_amount = $tr.find('input[name*="[po_lc_amount]"]').val();
                                                let in_process = $tr.find('input[name*="[in_process]"]').val();
                                                let paid = $tr.find('input[name*="[paid]"]').val();
                                                let balance = $tr.find('input[name*="[balance]"]').val();
                                                let req_amount = $('#po_reqamnt_' + row).val();

                                                $('#po_details_container_' + activeInvoiceId).append(
                                                    '<input type="hidden" name="po_details[' + activeInvoiceId + '][' + poIndex + '][checked]"      value="1">' +
                                                    '<input type="hidden" name="po_details[' + activeInvoiceId + '][' + poIndex + '][po_uniq_id]"   value="' + po_uniq_id + '">' +
                                                    '<input type="hidden" name="po_details[' + activeInvoiceId + '][' + poIndex + '][po_no]"        value="' + po_no + '">' +
                                                    '<input type="hidden" name="po_details[' + activeInvoiceId + '][' + poIndex + '][po_amount]"    value="' + po_amount + '">' +
                                                    '<input type="hidden" name="po_details[' + activeInvoiceId + '][' + poIndex + '][po_lc_amount]" value="' + po_lc_amount + '">' +
                                                    '<input type="hidden" name="po_details[' + activeInvoiceId + '][' + poIndex + '][in_process]"   value="' + in_process + '">' +
                                                    '<input type="hidden" name="po_details[' + activeInvoiceId + '][' + poIndex + '][paid]"         value="' + paid + '">' +
                                                    '<input type="hidden" name="po_details[' + activeInvoiceId + '][' + poIndex + '][balance]"      value="' + balance + '">' +
                                                    '<input type="hidden" name="po_details[' + activeInvoiceId + '][' + poIndex + '][req_amount]"   value="' + req_amount + '">'
                                                );

                                                poIndex++;
                                            });

                                            $('#poModal').modal('hide');
                                            calculateGrandTotal();
                                        }
                                    </script>
                                    <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                        <h4 class="errordiv_checkbox " id="errstr_checkbox" style="color:red;text-align:center;"></h4>
                                    </div>
                                <?php
                                }
                                ?>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-6 col-xs-12">
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="boe_no">BOE Number</label>
                                        <input type="text" name="boe_no" id="boe_no" class="form-control" placeholder="Enter BOE Number" value="<?php echo $boe_no; ?>" autocomplete="off">
                                        <span id="invNoFeedback"></span>
                                    </div>
                                    <div class="col-lg-12">
                                        <h5 class="errordiv_boeno " id="errstr_boeno" style="color:red;text-align:center;"></h5>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="boe_dt">BOE Date</label>
                                        <div class="input-group">
                                            <input type="text" name="boe_dt" class="form-control" id="boe_dt" placeholder="BOE Date" value="<?php echo $boe_dt; ?>">
                                            <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                            </span>
                                        </div>
                                        <div class="col-lg-12">
                                            <h5 class="errordiv_boedt" id="errstr_boedt" style="color:red;text-align:center;"></h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="col-lg-8 col-md-6 col-sm-12 col-xs-12">
                                    <div class="col-lg-10 col-md-10 col-sm-6 col-xs-12">
                                        <table class="table table-bordered append_feild">
                                            <thead class="thead-dark">
                                                <tr>
                                                    <th style="text-align: center;">Type</th>
                                                    <th style="text-align: center;">Attachment</th>
                                                    <th style="text-align: center;"></th>
                                                </tr>
                                            </thead>
                                            <tbody class="input_fields_wrap invoice_detail">
                                                <?php
                                                if (isset($_GET['id'])) {
                                                    $sqlAltch = mysqli_query($con, "SELECT `type_mst`,`atach_img` FROM `fin_lc_discunt_attach` WHERE `lc_discunt_id`='$id' ORDER BY `id` ASC");
                                                    if (mysqli_num_rows($sqlAltch) > 0) {
                                                        $k = 1;
                                                        $l = 500;
                                                        while ($ftch_atch = mysqli_fetch_object($sqlAltch)) {
                                                ?>
                                                            <tr class="tot_fields_wrap">
                                                                <td style="color: blue;" align="center">
                                                                    <select class="form-control select2 type_mst_select" id="type_mst<?php echo $l; ?>" name="type_mst[]">
                                                                        <option value="">-- Select Type --</option>
                                                                        <?php
                                                                        $mstr_typ = mysqli_query($con, "SELECT id,mstr_type_name FROM master_type_dtls WHERE parent_name='master-lcdiscounttypes'");
                                                                        if (mysqli_num_rows($mstr_typ) > 0) {
                                                                            while ($ftch_img = mysqli_fetch_object($mstr_typ)) {
                                                                                $mstr_id = $ftch_img->id;
                                                                                $mstr_type_name = $ftch_img->mstr_type_name;
                                                                                if (isset($_GET['id'])) {
                                                                                    $selected = ($mstr_id == $ftch_atch->type_mst) ? 'selected' : '';
                                                                                } else {
                                                                                    $selected = '';
                                                                                }

                                                                                echo '<option value="' . $mstr_id . '" ' . $selected . '>' . $mstr_type_name . '</option>';
                                                                            }
                                                                        } else {
                                                                            echo '<option value="">Data Not Found</option>';
                                                                        }
                                                                        ?>
                                                                    </select>
                                                                </td>
                                                                <td style="color: blue;" align="center">
                                                                    <?php if (!empty($ftch_atch->atach_img)) : ?>
                                                                        <div>
                                                                            <a href="uploads/mstr_typAtch/<?php echo $ftch_atch->atach_img; ?>" download>
                                                                                <?php echo $ftch_atch->atach_img; ?>
                                                                                <!-- <img src="<?php echo $ftch_atch->atach_img; ?>" alt="Attached Image" width="100" height="100"> -->
                                                                            </a>
                                                                        </div>
                                                                        <input type="hidden" name="existing_img[]" value="<?php echo $ftch_atch->atach_img; ?>">
                                                                    <?php endif; ?>
                                                                    <input type="file" name="atach_img[]" id="atach_img<?php echo $l; ?>" class="form-control">
                                                                </td>

                                                                <td style="color: blue;" align="center">
                                                                    <!-- <a href="javascript:void(0);" class="btn btn-primary btn-xs add_field_button">+</a> -->
                                                                    <?php
                                                                    if ($k == 1) {
                                                                    ?>
                                                                        <button class="btn btn-primary btn-xs add_append_button">+</button>
                                                                    <?php
                                                                    } else {
                                                                    ?>
                                                                        <button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button>
                                                                    <?php
                                                                    }
                                                                    ?>

                                                                </td>
                                                            </tr>
                                                    <?php
                                                            $k++;
                                                            $l++;
                                                        }
                                                    }
                                                } else {
                                                    ?>
                                                    <tr class="tot_fields_wrap">
                                                        <td style="color: blue;" align="center">
                                                            <select class="form-control select2 type_mst_select" id="type_mst1" name="type_mst[]">
                                                                <option value="">-- Select Type --</option>
                                                                <?php
                                                                $mstr_typ = mysqli_query($con, "SELECT id,mstr_type_name FROM master_type_dtls WHERE parent_name='master-lcdiscounttypes'");
                                                                if (mysqli_num_rows($mstr_typ) > 0) {
                                                                    while ($row = mysqli_fetch_object($mstr_typ)) {
                                                                        $mstr_id = $row->id;
                                                                        $mstr_type_name = $row->mstr_type_name;
                                                                        echo '<option value="' . $mstr_id . '">' . $mstr_type_name . '</option>';
                                                                    }
                                                                } else {
                                                                    echo '<option value="">Data Not Found</option>';
                                                                }
                                                                ?>
                                                            </select>
                                                        </td>
                                                        <td style="color: blue;" align="center">
                                                            <input type="file" name="atach_img[]" id="atach_img1" class="form-control atach_img">
                                                        </td>

                                                        <td style="color: blue;" align="center">
                                                            <!-- <a href="javascript:void(0);" class="btn btn-primary btn-xs add_field_button">+</a> -->
                                                            <button class="btn btn-primary btn-xs add_append_button">+</button>
                                                        </td>
                                                    </tr>
                                                    <script>
                                                        $(document).ready(function() {
                                                            function initializeSelect2(element) {
                                                                $(element).select2();
                                                            }
                                                            // Call initializeSelect2 for the newly added select elements
                                                            initializeSelect2('#type_mst1');
                                                        });
                                                    </script>
                                                <?php
                                                }
                                                ?>
                                            </tbody>

                                        </table>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                        <h4 class="errordiv_all " id="errstr_all" style="color:red;text-align:center;"></h4>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="mesg">Message</label>
                                        <textarea name="msg" id="mesg" class="form-control" rows="2" placeholder="Enter Message"></textarea>
                                        <span id="mesgError" class="text-danger"></span>
                                    </div>
                                    <div class="col-lg-12">
                                        <h5 class="errordiv_msg" id="errstr_msg" style="color:red;text-align:center;"></h5>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <input type="submit" name="<?php if (isset($_GET['id'])) {
                                                                echo "update";
                                                            } else {
                                                                echo "sbmt";
                                                            } ?>" id="sbmt" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                    echo "UPDATE";
                                                                                                                                                } else {
                                                                                                                                                    echo "SUBMIT";
                                                                                                                                                } ?>" class="btn btn-success mr-2" style="float: right; margin-right: 20px;">
                            </div>
                        </form>
                        <div class="modal fade" id="myModal" role="dialog">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title">Party Details</h4>
                                    </div>
                                    <div class="modal-body" style="padding-top:0px;">
                                        <div class="panel panel-info" style="margin-top: 10px;margin-bottom: 0px;">
                                            <div class="panel-body" id="showledgerstmtdiv">
                                                <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
                                                    <thead>
                                                        <tr class="warning">
                                                            <td colspan="4">
                                                                <strong>Supplier Name : </strong><span id="requester_name"><span><br>
                                                                        <strong>Organisation : </strong>ALL
                                                            </td>
                                                            <td colspan="3">
                                                                <strong>Opening Balance : </strong>₹<span id="opening_balance"><span>
                                                            </td>
                                                        </tr>
                                                        <tr class="info">
                                                            <th style="text-align: left;">S/N</th>
                                                            <th style="text-align: left;">Created Date</th>
                                                            <th style="text-align:left;">Invoice No</th>
                                                            <th style="text-align: left;">Organisation</th>
                                                            <th style="text-align: left;">Dr.</th>
                                                            <th style="text-align: left;">Cr.</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="tabledetails">
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<!-- /#page-wrapper -->
<?php if (isset($_GET['id'])) { ?>
    <script>
        $(document).ready(function() {
            loadLC_asignData();
        });
    </script>
<?php } ?>
<script>
    function loadLC_asignData() {
        var lc_no_id = $('#lc_no').val();

        if (lc_no_id != '') {
            $.ajax({
                url: 'get_lc_asignDatadtls.php',
                data: {
                    action: "lc_dtlsData",
                    lc_no_id: lc_no_id
                },
                dataType: 'json',
                type: 'GET',
                success: function(resp) {
                    if (resp && resp.lcasign_dtls_arr && resp.lcasign_dtls_arr.length > 0) {

                        var suplr_id, prj_id, purpse;

                        $.each(resp.lcasign_dtls_arr, function(index, item) {
                            $('#lc_dt').val(item.issudt);
                            $('#lc_amnt').val(item.amnt);
                            $('#org').val(item.orgnm);
                            $('#org_id').val(item.orgid);
                            $('#prj_nm').val(item.prj_nm);
                            $('#prj_id').val(item.prj_id);
                            $('#subprj_nm').val(item.sprj_nm);
                            $('#subprj_id').val(item.sprj_id);
                            $('#suplr_nm').val(item.suplr_nm);
                            $('#suplr_id').val(item.suplr_id);
                            $('#discunt_bnk').val(item.bnknm);
                            $('#discunt_bnk_id').val(item.bnkid);
                            $('#lcreqID').val(item.lcreqID);
                            $('#purpose').val(item.purpose);
                            $('#purpose_id').val(item.purpose_id);
                            suplr_id = item.suplr_id;
                            prj_id = item.prj_id;
                            purpse = item.purpose;
                        });

                        if ($.trim(purpse).toLowerCase() === "supplier") {

                            $.ajax({
                                url: '<?php echo SITE_URL; ?>/basic/finance/payment/supplierPayment/get_splrcrlmt_prj.php',
                                data: {
                                    sup_id: suplr_id
                                },
                                dataType: 'json',
                                type: 'POST',
                                success: function(response) {

                                    var rawCrLimit = response.suplramntcrltm;
                                    var supplierCrLimit = parseFloat(rawCrLimit) || 0; // STORE IN CLOSURE VARIABLE

                                    $("#Suplrcrlim").val(rawCrLimit);
                                    $("#crlim").val(rawCrLimit + ' Cr');
                                    $("#suplr_ovralid").val(response.suplr_ovralid);

                                    $.ajax({
                                        url: '<?php echo SITE_URL; ?>/basic/finance/payment/supplierPayment/suplr_relateAll_data.php',
                                        data: {
                                            action: "suplrAmountdtls",
                                            suplr_id: suplr_id
                                        },
                                        dataType: 'json',
                                        type: 'POST',
                                        success: function(response) {

                                            var ReqPendingAmountAdj = parseFloat(response.ReqPendingAmountAdj) || 0;
                                            var ReqPendingAmountJrnlExp = parseFloat(response.ReqPendingAmountJrnlExp) || 0;
                                            var DirectDebitPendingPay = parseFloat(response.DirectDebitPendingPay) || 0;

                                            $('#dcbal').val(response.debitCrdit);
                                            $('#suplr_dcbal').val(response.suplr_dr_crVal2);
                                            $('#inprocessAmntS').val(response.TotInprocss4Supplier);
                                            $('#inpamS').val(response.TotInprocss4Supplier);
                                            $('#pendingtoAsign').val(response.TotPendingPayAssign);
                                            $('#bankimport').val(response.TotPending4BankImport);
                                            $('#pendingtoApprove').val(response.TotPendingPayReq);
                                            $('#chqReqapvednotcncl').val(response.chqReqapvednotcncl);
                                            $("#adjPen").val(ReqPendingAmountAdj);
                                            $("#jrnlExpPen").val(ReqPendingAmountJrnlExp);
                                            $("#DirDbPen").val(DirectDebitPendingPay);

                                            // USE CLOSURE VARIABLE — not DOM read
                                            var drCrBalance = parseFloat(response.debitCrdit) || 0;
                                            var inprocAmount = parseFloat(response.TotInprocss4Supplier) || 0;
                                            var partyBalance = (supplierCrLimit + drCrBalance) - inprocAmount;

                                            var balFormatted;
                                            if (partyBalance === 0) {
                                                balFormatted = '0.00';
                                            } else if (partyBalance < 0) {
                                                balFormatted = Math.abs(partyBalance).toFixed(2) + ' Dr';
                                            } else {
                                                balFormatted = partyBalance.toFixed(2) + ' Cr';
                                            }
                                            $("#balnceAmntSuplr").val(balFormatted);
                                        },
                                        error: function(xhr, status, error) {
                                            console.error('Supplier AJAX 2 Error:', error);
                                        }
                                    });
                                },
                                error: function(xhr, status, error) {
                                    console.error('Supplier AJAX 1 Error:', error);
                                }
                            });


                            $.ajax({
                                url: '<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php',
                                data: {
                                    action: "getProjectReportValueNew",
                                    p_id: prj_id
                                },

                                type: 'POST',
                                success: function(response) {
                                    $("#Loader").html('');

                                    // Parse the JSON response
                                    var parsedResponse = JSON.parse(response);

                                    // ==========================================
                                    // 1. PROJECT DETAILS (From ProjectDtls array)
                                    // ==========================================
                                    $("#subprj_value").val(parsedResponse.ProjectDtls.project_value);
                                    $("#SprjCrL").val(parsedResponse.ProjectDtls.credit_amount);
                                    $("#SprjCrLId").val(parsedResponse.ProjectDtls.CrLimitID);
                                    $("#sprjOveralCollection").val(parsedResponse.ProjectDtls.totalCollAmt);

                                    // ==========================================
                                    // 2. THE MAIN TOTALS (From totals array)
                                    // ==========================================
                                    // Your A, B, C, D metrics
                                    $("#totInprcesAmntSubprjwise").val(parsedResponse.totals.A_GrandTotalPending);
                                    $("#totPenPayreqSubprjWise").val(parsedResponse.totals.B_PendingRequests);
                                    $("#totPenBankImpSubprjWise").val(parsedResponse.totals.C_PendingBankingImport);
                                    $("#totPenPayAsignSubprjWise").val(parsedResponse.totals.D_PendingAssignment);
                                    $("#H_PendingChequeEntry").val(parsedResponse.totals.H_PendingChequeEntry); //Newly did 16-04-2026
                                    $("#I_ApprovedChequeEntryNotIssued").val(parsedResponse.totals.I_ApprovedChequeEntryNotIssued); //Newly did 16-04-2026

                                    // The Overall Balances
                                    $("#subprj_Incvalue").val(parsedResponse.totals.GrandTotSuprjBalance);
                                    $("#subprj_Incvalue_SW").val(parsedResponse.totals.GrandTotSuprjBalance_SW);

                                    // The Dr/Cr Balances
                                    $("#sprjDRCRbalance").val(parsedResponse.totals.sprjWiseDRCRBalance);
                                    $("#sprjDRCRbalance_sw").val(parsedResponse.totals.sprjWiseDRCRBalance_sw);

                                    // Total Paid Amount (Mapped to our new G_ApprovedAssignment variable)
                                    $("#sprjOveralPaidAmount").val(parsedResponse.totals.G_ApprovedAssignment);

                                    // ==========================================
                                    // 3. DEBUG LEDGER SAVING (For Note 2!)
                                    // ==========================================
                                    // Instead of just saving the supplier arrays, we now save the ENTIRE debug ledger 
                                    // to sessionStorage. This way, when the user clicks on A, B, C, or D, you can 
                                    // easily pull this data to show them the exact Request IDs in your HTML modal/table!
                                    sessionStorage.setItem("financial_debug_ledger", JSON.stringify(parsedResponse.debug_ledger));
                                },
                                error: function(xhr, status, error) {
                                    console.error('AJAX 3 Error:', error);
                                }
                            });

                            get_invno();
                        } else {
                            $.ajax({
                                url: '<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php',
                                data: {
                                    action: 'getProject&value',
                                    vendornm: suplr_id
                                },
                                type: 'POST',
                                success: function(response) {
                                    var resp = JSON.parse(response);

                                    var rawCrLimit = resp.crdtlmt;
                                    var vendorCrLimit = parseFloat(rawCrLimit) || 0; // STORE IN CLOSURE VARIABLE

                                    $("#Suplrcrlim").val(rawCrLimit);
                                    $("#crlim").val(rawCrLimit + ' Cr');
                                    $("#suplr_ovralid").val(resp.crdtlmtid);

                                    $.ajax({
                                        url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                                        data: {
                                            action: 'totalamtreqVendorBasis',
                                            vnd_id: suplr_id,
                                        },
                                        beforeSend: function() {
                                            $("#Loader").html('<div id="preloader-background"><div id="circle-loader" style="position:fixed;left:0;right:0;margin:0 auto;"></div></div>');
                                        },
                                        type: 'POST',
                                        success: function(response) {
                                            $("#Loader").html('');
                                            var p = JSON.parse(response);

                                            var DirectDebitPendingPay = p.DirectDebitPendingPay;
                                            var ReqPendingAmountAdj = p.ReqPendingAmountAdj;
                                            var ReqPendingAmountJrnlExp = p.ReqPendingAmountJrnlExp;
                                            var TotPendingPayReq = p.TotPendingPayReq;
                                            var TotPendingPayAssign = p.TotPendingPayAssign;
                                            var TotPending4BankImport = p.TotPending4BankImport;
                                            var debitCrdit = p.debitCrdit;
                                            var TotInprocss4Vendor = p.TotInprocss4Vendor;

                                            // Format debitCrdit display
                                            var dcNum = parseFloat(debitCrdit) || 0;
                                            var debitCreditFrmted;
                                            if (dcNum === 0) {
                                                debitCreditFrmted = '0.00';
                                            } else if (dcNum > 0) {
                                                debitCreditFrmted = dcNum.toFixed(2) + ' Cr';
                                            } else {
                                                debitCreditFrmted = Math.abs(dcNum).toFixed(2) + ' Dr';
                                            }

                                            // Format TotInprocss4Vendor display
                                            var inpNum = parseFloat(TotInprocss4Vendor) || 0;
                                            var inprocFrmted = inpNum === 0 ? '0.00' : inpNum.toFixed(2) + ' Dr';

                                            $("#suplr_dcbal").val(debitCreditFrmted);
                                            $("#dcbal").val(dcNum.toFixed(2));
                                            $("#inprocessAmntS").val(inprocFrmted);
                                            $("#pendingtoApprove").val(TotPendingPayReq);
                                            $("#pendingtoAsign").val(TotPendingPayAssign);
                                            $("#bankimport").val(TotPending4BankImport);
                                            $("#adjPen").val(ReqPendingAmountAdj);
                                            $("#jrnlExpPen").val(ReqPendingAmountJrnlExp);
                                            $("#DirDbPen").val(DirectDebitPendingPay);

                                            // USE CLOSURE VARIABLE — not DOM read
                                            var drCrBalance = parseFloat(p.debitCrdit) || 0;
                                            var inprocAmount = parseFloat(p.TotInprocss4Vendor) || 0;
                                            var vend_balance = (vendorCrLimit + drCrBalance) - inprocAmount;

                                            var balFrmted;
                                            if (vend_balance === 0) {
                                                balFrmted = '0.00';
                                            } else if (vend_balance < 0) {
                                                balFrmted = Math.abs(vend_balance).toFixed(2) + ' Dr';
                                            } else {
                                                balFrmted = vend_balance.toFixed(2) + ' Cr';
                                            }
                                            $("#balnceAmntSuplr").val(balFrmted);
                                        },
                                        error: function(xhr, status, error) {
                                            console.error('Vendor AJAX 2 Error:', error);
                                        }
                                    });
                                },
                                error: function(xhr, status, error) {
                                    console.error('Vendor AJAX 1 Error:', error);
                                }
                            });

                            $.ajax({
                                url: '<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php',
                                data: {
                                    action: "getProjectReportValueNew",
                                    p_id: prj_id
                                },

                                type: 'POST',
                                success: function(response) {
                                    $("#Loader").html('');

                                    // Parse the JSON response
                                    var parsedResponse = JSON.parse(response);

                                    // ==========================================
                                    // 1. PROJECT DETAILS (From ProjectDtls array)
                                    // ==========================================
                                    $("#subprj_value").val(parsedResponse.ProjectDtls.project_value);
                                    $("#SprjCrL").val(parsedResponse.ProjectDtls.credit_amount);
                                    $("#SprjCrLId").val(parsedResponse.ProjectDtls.CrLimitID);
                                    $("#sprjOveralCollection").val(parsedResponse.ProjectDtls.totalCollAmt);

                                    // ==========================================
                                    // 2. THE MAIN TOTALS (From totals array)
                                    // ==========================================
                                    // Your A, B, C, D metrics
                                    $("#totInprcesAmntSubprjwise").val(parsedResponse.totals.A_GrandTotalPending);
                                    $("#totPenPayreqSubprjWise").val(parsedResponse.totals.B_PendingRequests);
                                    $("#totPenBankImpSubprjWise").val(parsedResponse.totals.C_PendingBankingImport);
                                    $("#totPenPayAsignSubprjWise").val(parsedResponse.totals.D_PendingAssignment);
                                    $("#H_PendingChequeEntry").val(parsedResponse.totals.H_PendingChequeEntry); //Newly did 16-04-2026
                                    $("#I_ApprovedChequeEntryNotIssued").val(parsedResponse.totals.I_ApprovedChequeEntryNotIssued); //Newly did 16-04-2026

                                    // The Overall Balances
                                    $("#subprj_Incvalue").val(parsedResponse.totals.GrandTotSuprjBalance);
                                    $("#subprj_Incvalue_SW").val(parsedResponse.totals.GrandTotSuprjBalance_SW);

                                    // The Dr/Cr Balances
                                    $("#sprjDRCRbalance").val(parsedResponse.totals.sprjWiseDRCRBalance);
                                    $("#sprjDRCRbalance_sw").val(parsedResponse.totals.sprjWiseDRCRBalance_sw);

                                    // Total Paid Amount (Mapped to our new G_ApprovedAssignment variable)
                                    $("#sprjOveralPaidAmount").val(parsedResponse.totals.G_ApprovedAssignment);

                                    // ==========================================
                                    // 3. DEBUG LEDGER SAVING (For Note 2!)
                                    // ==========================================
                                    // Instead of just saving the supplier arrays, we now save the ENTIRE debug ledger 
                                    // to sessionStorage. This way, when the user clicks on A, B, C, or D, you can 
                                    // easily pull this data to show them the exact Request IDs in your HTML modal/table!
                                    sessionStorage.setItem("financial_debug_ledger", JSON.stringify(parsedResponse.debug_ledger));
                                },
                                error: function(xhr, status, error) {
                                    console.error('AJAX 3 Error:', error);
                                }
                            });

                            get_jobinvno();

                        }

                        if ($.trim(purpse).toLowerCase() === "supplier") {

                            detialmodels = function(usrtype, clickedInputField) {
                                $("#invdtlmodbdy").html("");
                                $("#invdtlmodhead").html("Supplier Invoice Details");
                                var action = "";
                                var variable1 = '';
                                var variable2 = '';
                                var variable3 = '';
                                var splrnm = $('#suplr_id').val();
                                if (clickedInputField == 'detailsView') {
                                    action = "detailsView";
                                    var suplirid = splrnm;
                                    var totl_inpamntS = $('#inpamS').val();
                                    var pendingtoAsign = $('#pendingtoAsign').val();
                                    var pendingtoApprove = $('#pendingtoApprove').val();
                                    var penToBankingImport = $('#bankimport').val();
                                    var chqReqapvednotcncl = $('#chqReqapvednotcncl').val();
                                    var adjPen = $("#adjPen").val();
                                    var jrnlExpPen = $("#jrnlExpPen").val();
                                    var DirDbPen = $("#DirDbPen").val();
                                    $("#invdtlmodhead").html('Tottal Inprocess Amount Details');
                                } else if (clickedInputField == 'suplrCreditLimit_dtls') {
                                    action = "suplrCreditLimit_dtls";
                                    var suplirid = $('#suplr_ovralid').val();
                                    $("#invdtlmodhead").html('Supplier Credit Limit Details');
                                }
                                $.ajax({
                                    url: "<?php echo SITE_URL; ?>/basic/finance/payment/supplierPayment/suplr_relateAll_data.php",
                                    type: "POST",
                                    data: {
                                        action: action,
                                        suplirid: suplirid,
                                        totl_inpamntS: totl_inpamntS,
                                        usrtype: usrtype,
                                        pendingtoAsign: pendingtoAsign,
                                        pendingtoApprove: pendingtoApprove,
                                        penToBankingImport: penToBankingImport,
                                        chqReqapvednotcncl: chqReqapvednotcncl,
                                        variable1: adjPen,
                                        variable2: jrnlExpPen,
                                        variable3: DirDbPen,
                                    },
                                    success: function(res) {
                                        $("#invdtlmodbdy").html(res);
                                    }
                                });
                            };

                            showSupplierledger = function() {
                                var splrnm_id = $('#suplr_id').val();
                                $.ajax({
                                    url: "<?php echo SITE_URL; ?>/basic/finance/payment/supplierPayment/suplr_relateAll_data.php",
                                    type: "POST",
                                    data: {
                                        action: "showsupplierledgerstmt",
                                        cust_id: splrnm_id,
                                    },
                                    success: function(res) {
                                        $(".modal-title").html("Supplier Ledger Statement");
                                        $(".modal-body").html(res);
                                    }
                                });
                            };

                            extractDetails = function(usrtype, clickedInputField) {
                                var suppliercrlimitID = $("#suplr_ovralid").val();
                                var jocrlimid = $("#jocrlimid").val();
                                var splrnm = $('#suplr_id').val();
                                var j_o_no = $('#jobodrnum').val();
                                var p_no = $('#prj_id').val();
                                var action = "";
                                var variable1 = '';
                                var variable2 = '';
                                var variable3 = '';
                                var variable4 = '';
                                var variable5 = '';
                                var variable6 = '';
                                var variable7 = '';
                                if (clickedInputField != 'getSubdetails') {
                                    $("#invdtlmodhead").html('Your Request is in the way. Please wait....');
                                    $("#invdtlmodbdy").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>');
                                } else {
                                    $("#invdtlmodhead3").html('Your Request is in the way. Please wait....');
                                    $("#invdtlmodbdy3").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>');
                                }
                                if (clickedInputField == 'SubPrjCrlView') {
                                    action = "SubPrjCrlView";
                                    variable1 = $('#SprjCrLId').val();
                                    variable2 = p_no;
                                    variable3 = $('#subPrj').val();
                                } else if (clickedInputField == 'sprjDtlsview') {
                                    action = "sprjDtlsview";
                                    variable1 = p_no;
                                    variable3 = $("#totInprcesAmntSubprjwise").val();
                                    variable4 = $("#totPenPayreqSubprjWise").val();
                                    variable5 = $("#totPenPayAsignSubprjWise").val();
                                    variable6 = $("#totPenBankImpSubprjWise").val();
                                    variable2 = $('#H_PendingChequeEntry').val();
                                    variable7 = $('#I_ApprovedChequeEntryNotIssued').val();
                                } else if (clickedInputField == 'sprjDRCRDtlsview') {
                                    action = "sprjDRCRDtlsview";
                                    variable1 = p_no;
                                    variable2 = $('#subPrj').val();
                                    variable3 = $('#sprjOveralCollection').val();
                                    variable4 = $('#sprjDRCRbalance').val();
                                    variable5 = $('#sprjOveralPaidAmount').val();
                                } else if (clickedInputField == 'getSubdetails') {
                                    action = "getSubdetails";
                                    variable1 = p_no;
                                    variable2 = $('#subPrj').val();
                                    variable3 = usrtype;
                                }
                                $.ajax({
                                    url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                                    type: "POST",
                                    data: {
                                        action: action,
                                        variable1: variable1,
                                        variable2: variable2,
                                        variable3: variable3,
                                        variable4: variable4,
                                        variable5: variable5,
                                        variable6: variable6,
                                        variable7: variable7,
                                    },
                                    success: function(res) {
                                        if (clickedInputField == 'getSubdetails') {
                                            $("#invdtlmodhead3").html("Details view ");
                                            $("#invdtlmodbdy3").empty().html(res);
                                        } else {
                                            $("#invdtlmodbdy").empty().html(res);
                                            if (clickedInputField == "Vcrlimit") {
                                                $("#invdtlmodhead").html('Vendor Credit Limit Details');
                                            } else if (clickedInputField == "jobCrlimit") {
                                                $("#invdtlmodhead").html('Job Order Credit Limit Details');
                                            } else if (clickedInputField == "SubPrjCrlView") {
                                                $("#invdtlmodhead").html('Project Credit Limit Details');
                                            } else if (clickedInputField == "sprjDtlsview") {
                                                $("#invdtlmodhead").html("Details view of Project's  Inprocess Amount ");
                                            } else if (clickedInputField == 'jobodervalue') {
                                                $("#invdtlmodhead").html('Job Oder Details View ');
                                            } else if (clickedInputField == 'sprjDRCRDtlsview') {
                                                $("#invdtlmodhead").html('Project  Wise Debit / Credit Balance ');
                                            } else if (clickedInputField == 'invcval') {
                                                $("#invdtlmodhead").html('Approved Vendor Invoice Details ');
                                            }
                                        }
                                    }
                                });
                            };

                            DetailsViewofThis = function(Types, category) {
                                $("#invdtlmodbdy3").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>');
                                var splrnm = $('#suplr_id').val();
                                var p_no = $('#prj_id').val();
                                if (category == 'PR0243-SP' || category == 'CR0999-SP' || category == 'CR01-SP' || category == 'PBNK-SP' || category == 'PA01-SP') {
                                    var URL = "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php";
                                } else {
                                    var URL = "<?php echo SITE_URL; ?>/basic/finance/payment/supplierPayment/suplr_relateAll_data.php";
                                }
                                $("#invdtlmodhead3").html(Types);
                                $.ajax({
                                    url: URL,
                                    type: "POST",
                                    data: {
                                        action: 'DetailsViewofThis',
                                        subAction: category,
                                        suplir_id: splrnm,
                                        p_no: p_no,
                                    },
                                    success: function(res) {
                                        $("#invdtlmodbdy3").html(res);
                                    }
                                });
                            };

                            extractDetailsFor_InprocesAmntdtls = function(usrtype, action, suplir_id) {
                                var amnt = '';
                                $("#invdtlmodhead_dtls").html('Supplier Payment Inprocess Amount Details');
                                if (action == "inprcesAmntAlldetails" && usrtype == "inprocessAmntPending") {
                                    amnt = $('#pendingtoApprove').val();
                                }
                                if (action == "inprcesAmntAllBnkImptdetails" && usrtype == "inprocessAmntBnkImpt") {
                                    amnt = $('#bankimport').val();
                                }
                                if (action == "inprcesAmntAllFinlAsigndetails" && usrtype == "inprocessAmntFinlAsign") {
                                    amnt = $('#pendingtoAsign').val();
                                }
                                $.ajax({
                                    url: "<?php echo SITE_URL; ?>/basic/finance/payment/supplierPayment/suplr_relateAll_data.php",
                                    type: "POST",
                                    data: {
                                        action: action,
                                        suplir_id: suplir_id,
                                        usrtype: usrtype,
                                        amnt: amnt
                                    },
                                    success: function(res) {
                                        $("#invdtlmodbdy_dtls").html(res);
                                    }
                                });
                            };

                        } else {

                            extractDetails = function(usrtype, clickedInputField) {
                                var VendorcrlimitID = $("#suplr_ovralid").val();
                                var jocrlimid = $("#jocrlimid").val();
                                var vnd_id = $('#suplr_id').val();
                                var j_o_no = $('#jobodrnum').val();
                                var p_no = $('#prj_id').val();
                                var action = "";
                                var variable1 = '';
                                var variable2 = '';
                                var variable3 = '';
                                var variable4 = '';
                                var variable5 = '';
                                var variable6 = '';
                                var variable7 = '';
                                if (clickedInputField != 'getSubdetails') {
                                    $("#invdtlmodhead").html('Your Request is in the way. Please wait....');
                                    $("#invdtlmodbdy").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>');
                                } else {
                                    $("#invdtlmodhead3").html('Your Request is in the way. Please wait....');
                                    $("#invdtlmodbdy3").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>');
                                }
                                if (clickedInputField === 'Vcrlimit') {
                                    action = "crlDtlsSri";
                                    variable1 = VendorcrlimitID;
                                } else if (clickedInputField === 'invcval') {
                                    action = "vendinvoices";
                                    variable1 = vnd_id;
                                    variable2 = j_o_no;
                                    variable3 = p_no;
                                } else if (clickedInputField == 'jobCrlimit') {
                                    action = "crlDtlsSri";
                                    variable1 = jocrlimid;
                                } else if (clickedInputField == 'jobodervalue') {
                                    action = "jobodervalue";
                                    variable1 = vnd_id;
                                    variable2 = j_o_no;
                                } else if (clickedInputField == 'SubPrjCrlView') {
                                    action = "SubPrjCrlView";
                                    variable1 = $('#SprjCrLId').val();
                                    variable2 = p_no;
                                    variable3 = $('#subprj_id').val();
                                } else if (clickedInputField == 'sprjDtlsview') {
                                    action = "sprjDtlsview";
                                    variable1 = p_no;
                                    variable3 = $("#totInprcesAmntSubprjwise").val();
                                    variable4 = $("#totPenPayreqSubprjWise").val();
                                    variable5 = $("#totPenPayAsignSubprjWise").val();
                                    variable6 = $("#totPenBankImpSubprjWise").val();
                                    variable2 = $('#H_PendingChequeEntry').val();
                                    variable7 = $('#I_ApprovedChequeEntryNotIssued').val();
                                } else if (clickedInputField == 'sprjDRCRDtlsview') {
                                    action = "sprjDRCRDtlsview";
                                    variable1 = p_no;
                                    variable2 = $('#subprj_id').val();
                                    variable3 = $('#sprjOveralCollection').val();
                                    variable4 = $('#sprjDRCRbalance').val();
                                    variable5 = $('#sprjOveralPaidAmount').val();
                                } else if (clickedInputField == 'getSubdetails') {
                                    action = "getSubdetails";
                                    variable1 = p_no;
                                    variable2 = $('#subprj_id').val();
                                    variable3 = usrtype;
                                }
                                $.ajax({
                                    url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                                    type: "POST",
                                    data: {
                                        action: action,
                                        variable1: variable1,
                                        variable2: variable2,
                                        variable3: variable3,
                                        variable4: variable4,
                                        variable5: variable5,
                                        variable6: variable6,
                                        variable7: variable7,
                                    },
                                    success: function(res) {
                                        if (clickedInputField == 'getSubdetails') {
                                            $("#invdtlmodhead3").html("Details view ");
                                            $("#invdtlmodbdy3").empty().html(res);
                                        } else {
                                            $("#invdtlmodbdy").empty().html(res);
                                            if (clickedInputField == "Vcrlimit") {
                                                $("#invdtlmodhead").html('Vendor Credit Limit Details');
                                            } else if (clickedInputField == "jobCrlimit") {
                                                $("#invdtlmodhead").html('Job Order Credit Limit Details');
                                            } else if (clickedInputField == "SubPrjCrlView") {
                                                $("#invdtlmodhead").html('Project Credit Limit Details');
                                            } else if (clickedInputField == "sprjDtlsview") {
                                                $("#invdtlmodhead").html("Details view of Project's  Inprocess Amount ");
                                            } else if (clickedInputField == 'jobodervalue') {
                                                $("#invdtlmodhead").html('Job Oder Details View ');
                                            } else if (clickedInputField == 'sprjDRCRDtlsview') {
                                                $("#invdtlmodhead").html('Project  Wise Debit / Credit Balance ');
                                            } else if (clickedInputField == 'invcval') {
                                                $("#invdtlmodhead").html('Approved Vendor Invoice Details ');
                                            }
                                        }
                                    }
                                });
                            };

                            extractDetails2 = function(button) {
                                var invid = $(button).siblings('.inv_id').val();
                                $("#invdtlmodbdy3").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>');
                                $.ajax({
                                    url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                                    type: "POST",
                                    data: {
                                        action: 'vendInvDtls',
                                        invid: invid,
                                    },
                                    success: function(res) {
                                        $("#invdtlmodbdy3").empty().html(res);
                                    }
                                });
                            };

                            ImpsDetailsModal = function(usrtype, clickedInputField) {
                                $("#invdtlmodbdy").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>');
                                var j_o_no = $('#jobodrnum').val();
                                var vnd_id = $('#suplr_id').val();
                                var resButNotApprv = '';
                                var penToAssign = '';
                                var totInprocessAmount = '';
                                var penToBankingImport = '';
                                var adjEntry = $("#adjPen").val();
                                var JournalExp = $("#jrnlExpPen").val();
                                var variable1 = '';
                                var variable2 = '';
                                var variable3 = '';
                                if (clickedInputField == 'vendorWiseDetails') {
                                    action = "vendorWiseDetails";
                                    resButNotApprv = $("#pendingtoApprove").val();
                                    penToAssign = $("#pendingtoAsign").val();
                                    totInprocessAmount = $("#inprocessAmntS").val();
                                    penToBankingImport = $("#bankimport").val();
                                    variable1 = adjEntry;
                                    variable2 = JournalExp;
                                    variable3 = $("#DirDbPen").val();
                                    $("#invdtlmodhead").html('Total Inprocess Amount Details');
                                } else if (clickedInputField == 'JoWiseDetailsView') {
                                    action = "JoWiseDetailsView";
                                    resButNotApprv = $("#JoWisPayrqPen").val();
                                    penToAssign = $("#JoWisPayAssignPen").val();
                                    penToBankingImport = $("#bnkingImpPending").val();
                                    totInprocessAmount = $("#prosAmnt").val();
                                    variable2 = $("#directDbitJo").val();
                                    $("#invdtlmodhead").html('Job Order Wise:Total In-process Amount');
                                } else if (clickedInputField == 'bmsWiseDetails') {
                                    action = "bmsWiseDetails";
                                    resButNotApprv = $("#totalPendingAmount").val();
                                    penToBankingImport = $("#bankingImportPending").val();
                                    penToAssign = $("#AssignPendingAmount").val();
                                    totInprocessAmount = $("#inprocess_amount").val();
                                    variable1 = $("#work_desc").val();
                                    variable2 = $("#subprjid").val();
                                    $("#invdtlmodhead").html('BMS Wise: Total Inprocess Amount Details');
                                }
                                $.ajax({
                                    url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                                    type: "POST",
                                    data: {
                                        action: action,
                                        vnd_id: vnd_id,
                                        j_o_no: j_o_no,
                                        resButNotApprv: resButNotApprv,
                                        penToAssign: penToAssign,
                                        penToBankingImport: penToBankingImport,
                                        totInprocessAmount: totInprocessAmount,
                                        variable1: variable1,
                                        variable2: variable2,
                                        variable3: variable3,
                                    },
                                    success: function(res) {
                                        $("#invdtlmodbdy").html(res);
                                    }
                                });
                            };

                            DetailsViewofThis = function(Types, category) {
                                $("#invdtlmodbdy3").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>');
                                var vnd_id = $('#suplr_id').val();
                                var JoId = $('#jobodrnum').val();
                                var p_no = $('#prj_id').val();
                                var sp_no = $('#subprj_id').val();
                                var bmsid = '';
                                if ($('#bmsid').length) {
                                    bmsid = $('#bmsid').val();
                                }
                                $("#invdtlmodhead3").html(Types);
                                $.ajax({
                                    url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                                    type: "POST",
                                    data: {
                                        action: 'DetailsViewofThis',
                                        subAction: category,
                                        p_no: p_no,
                                        sp_no: sp_no,
                                        vnd_id: vnd_id,
                                        JoId: JoId,
                                        bmsid: bmsid,
                                    },
                                    success: function(res) {
                                        $("#invdtlmodbdy3").html(res);
                                    }
                                });
                            };

                            showvendorledger = function() {
                                var vnd_id = $('#suplr_id').val();
                                $("#invdtlmodhead").html("Please Wait for a While...");
                                $("#invdtlmodbdy").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>');
                                $.ajax({
                                    url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                                    type: "POST",
                                    data: {
                                        action: "showvendorledgerstmt",
                                        cust_id: vnd_id,
                                    },
                                    success: function(res) {
                                        // $("#invdtlmodhead").html("Vendor Ledger Statement");
                                        // $("#invdtlmodbdy").html(res);
                                        $(".modal-title").html("Vendor Ledger Statement");
                                        $(".modal-body").html(res);
                                    }
                                });
                            };

                        }

                    } else {
                        alert('No data found or incorrect response structure.');
                    }
                }
            });
        } else {
            $('#lc_dt').val('');
            $('#lc_amnt').val('');
            $('#org').val('');
            $('#org_id').val('');
            $('#prj_nm').val('');
            $('#prj_id').val('');
            $('#suplr_nm').val('');
            $('#suplr_id').val('');
            $('#discunt_bnk').val('');
            $('#discunt_bnk_id').val('');
            $('#lcreqID').val('');
        }
    }

    // =====================================================================
    // Smart onclick wrappers — check purpose at call time and route correctly
    // =====================================================================
    function smartCreditLimit(usrtype, clickedInputField) {
        var purpose = $.trim($('#purpose').val()).toLowerCase();
        if (purpose === 'supplier') {
            detialmodels(usrtype, clickedInputField); // ✅ use the passed parameters
        } else {
            extractDetails(usrtype, 'Vcrlimit');
        }
    }

    function smartLedger() {
        var purpose = $.trim($('#purpose').val()).toLowerCase();
        if (purpose === 'supplier') {
            showSupplierledger();
        } else {
            showvendorledger();
        }
    }

    function smartInprocess(usrtype, clickedInputField) {
        var purpose = $.trim($('#purpose').val()).toLowerCase();
        if (purpose === 'supplier') {
            detialmodels(usrtype, clickedInputField);
        } else {
            ImpsDetailsModal('', 'vendorWiseDetails');
        }
    }
</script>
<script>
    function get_invno() {
        var lc_no = $('#lc_no').val();
        if (lc_no != '') {
            $.ajax({
                url: 'get_invoic_dtls.php',
                data: {
                    lc_no: lc_no
                },
                type: 'GET',
                success: function(response) {
                    $('#orderdtls').html(response);
                }
            });
        } else {
            $('#orderdtls').html('');
            $("#invoice_number").val('');
            $("#invcamnt").val('');
            $(".blnc_amnt").val('');
            $(".trade_paid").val('');
            $(".trade_inprocess").val('');
            $(".paid").val('');
            $(".inprocess").val('');
            $(".invcamount").val('');
            $(".paid").val('');
            $("#totl_amt_discunt").val('');
        }
    }

    function get_jobinvno() {
        var lc_no = $('#lc_no').val();
        if (lc_no != '') {
            var lc_no = $('#lc_no').val();
            if (lc_no != '') {
                $.ajax({
                    url: 'get_jon_invoic_dtls.php',
                    data: {
                        lc_no: lc_no
                    },
                    type: 'GET',
                    success: function(response) {
                        $('#orderdtls').html(response);
                    }
                });
            } else {
                $('#orderdtls').html('');
                $("#invoice_number").val('');
                $("#invcamnt").val('');
                $(".blnc_amnt").val('');
                $(".trade_paid").val('');
                $(".trade_inprocess").val('');
                $(".paid").val('');
                $(".inprocess").val('');
                $(".invcamount").val('');
                $(".paid").val('');
                $("#totl_amt_discunt").val('');
            }
        }
    }
    //- only edit time 
</script>
<script type="text/javascript">
    var max_fields = 200; //Maximum input boxes allowed
    var wrapper = $(".append_feild"); //Fields wrapper
    var add_button = $(".add_append_button"); //Add button ID
    var x = 1; //initlal text box count
    var y = 1;
    //- select option
    function initializeSelect2(element) {
        $(element).select2();
    }

    $(add_button).click(function(e) { //on add input button click
        e.preventDefault();
        if (x < max_fields) { //max input box allowed
            x++; //text box increment
            y++;
            $(wrapper).append('<tr id="append" class="tot_fields_wrap">' +
                '<td style="color: blue;" align="center"><select class="form-control select2 type_mst_select" id="type_mst' + y + '" name="type_mst[]" ><option value="">-- Select Type --</option><?php
                    $mstr_typ = mysqli_query($con, "SELECT id,mstr_type_name FROM master_type_dtls WHERE parent_name='master-lcdiscounttypes'");
                    if (mysqli_num_rows($mstr_typ) > 0) {
                        while ($row = mysqli_fetch_object($mstr_typ)) {
                            $mstr_id = $row->id;
                            $mstr_type_name = $row->mstr_type_name;
                            echo '<option value="' . $mstr_id . '">' . $mstr_type_name . '</option>';
                        }
                    } else {
                        echo '<option value="">Data Not Found</option>';
                    }
                    ?></select></td>' +
                '<td style="color: blue;" align="center"><input type="file" name="atach_img[]" id="atach_img' + y + '" class="form-control atach_img" ></td>' +
                '<td><button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button></td></tr>');
        } else {
            alert('Maximum ' + max_fields + ' groups are allowed.');
        }


        initializeSelect2('#type_mst' + y);
    });
    $(".append_feild").on("click", ".remove_field", function(e) { //user click on remove text
        e.preventDefault();
        $(this).closest('tr').remove();
    });

    // Prevent duplicate selections
    $(wrapper).on("change", ".type_mst_select", function() {
        let selectedValues = [];
        let hasDuplicate = false;

        $(".type_mst_select").each(function() {
            let val = $(this).val();
            if (val && selectedValues.includes(val)) {
                hasDuplicate = true;
                return false; // break
            }
            selectedValues.push(val);
        });

        if (hasDuplicate) {
            alert("Duplicate 'Type' selection is not allowed.");
            $(this).val('').trigger('change');
        }
    });

    // Initialize select2 for existing elements on page load
    $(document).ready(function() {
        initializeSelect2('.type_mst_select');
    });
</script>
<script>
    $('#boe_dt').datetimepicker({
        allowInputToggle: true,
        showClose: true,
        showClear: true,
        showTodayButton: true,
        format: "DD/MM/YYYY",
        //format: "DD/MM/YYYY hh:mm:ss A",
        icons: {
            time: 'fa-sharp fa-solid fa-alarm-clock',
            date: 'fa-duotone fa-trash-can',
            up: 'fa fa-chevron-up',
            down: 'fa fa-chevron-down',
            previous: 'fa fa-chevron-left',
            next: 'fa fa-chevron-right',
            today: 'fa fa-chevron-up',
            clear: 'fa fa-trash',
            close: 'fa fa-close'
        },
    });
</script>
<script type="text/javascript">

    /**
 * Parses a balance value that may contain 'Dr' or 'Cr' suffix.
 * Dr (Debit)  => negative value
 * Cr (Credit) => positive value
 * Plain number => treated as positive
 */
function parseBalanceValue(rawValue) {
    if (rawValue === undefined || rawValue === null) return 0;

    var str = String(rawValue).trim();
    if (str === '') return 0;

    // Detect Dr / Cr suffix (case-insensitive)
    var upper = str.toUpperCase();
    var isDr = upper.indexOf('DR') !== -1;
    var isCr = upper.indexOf('CR') !== -1;

    // Strip non-numeric characters (keep digits, dot, minus)
    var numericStr = str.replace(/[^0-9.\-]/g, '');
    var num = parseFloat(numericStr);
    if (isNaN(num)) return 0;

    // Apply sign convention: Dr = negative, Cr = positive
    if (isDr) {
        return -Math.abs(num);
    }
    if (isCr) {
        return Math.abs(num);
    }
    return num;
}
    
    function valid() {

        var lc_no = $("#lc_no").val();
        var lc_dt = $("#lc_dt").val();
        var lc_amnt = $("#lc_amnt").val();
        var org = $("#org").val();
        var prj_nm = $("#prj_nm").val();
        var suplr_nm = $("#suplr_nm").val();
        var discunt_bnk = $("#discunt_bnk").val();
        var boe_no = $("#boe_no").val();
        var boe_dt = $("#boe_dt").val();
        var mesg = $("#mesg").val();
        var totl_amt_discunt = $("#totl_amt_discunt").val();
        var checked = $("#chcl:checked").length > 0;
        var lcDiscId = $("#lcdiscID").val();
        //var checkboxes = $("input[name='check_inv']:checked").length; 

        var type_mst = document.querySelectorAll("select[name='type_mst[]']");
        var atach_img = document.querySelectorAll("input[name='atach_img[]']");
        var existingImgInputs = document.querySelectorAll("input[name='existing_img[]']");

        if (lc_no == "") {
            //$('select[name="lc_no"]').select2('open');
            $('select[name="lc_no"]').focus('open');
            $("#errstr_lcid").text("! LC Number is Required");
            $(".errordiv_lcid").show().delay(6000).fadeOut();
            return false;
        } else if (lc_dt == "") {
            $("#lc_dt").focus();
            $("#errstr_lcdt").text("! LC Date is Required");
            $(".errordiv_lcdt").show().delay(6000).fadeOut();
            return false;
        } else if (lc_amnt == "") {
            $("#lc_amnt").focus();
            $("#errstr_lcamnt").text("! LC Amount is Required");
            $(".errordiv_lcamnt").show().delay(6000).fadeOut();
            return false;
        } else if (org == "") {
            $("#org").focus();
            $("#errstr_org").text("! Organisation is Required");
            $(".errordiv_org").show().delay(6000).fadeOut();
            return false;
        } else if (prj_nm == "") {
            $("#prj_nm").focus();
            $("#errstr_prjid").text("! Project Name is Required");
            $(".errordiv_prjid").show().delay(6000).fadeOut();
            return false;
        } else if (suplr_nm == "") {
            $("#suplr_nm").focus();
            $("#errstr_suplrnm").text("! Supplier Name is Required");
            $(".errordiv_suplrnm").show().delay(6000).fadeOut();
            return false;
        } else if (discunt_bnk == "") {
            $("#discunt_bnk").focus();
            $("#errstr_discbnk").text("! Discount from Bank is Required");
            $(".errordiv_discbnk").show().delay(6000).fadeOut();
            return false;
        } 

        /* ===== NEW VALIDATION: Total PO Balance vs Project Balance ===== */
        var totalPOBalance = 0;
        var totalPOBalance = parseFloat($('#totl_po_balance').val()) || 0;

        //alert(totalPOBalance);

        var projectBalance = parseBalanceValue($('#subprj_Incvalue_SW').val());
        if (projectBalance < 0) {
            alert(
                "Validation Failed!\n\n" +
                "Project Balance is in Dr (Debit): " + projectBalance.toFixed(2) + "\n" +
                "Cannot proceed with a negative Project Balance."
            );
            return false;
        }
        if (totalPOBalance > projectBalance) {
            alert(
                "Validation Failed!\n\n" +
                "Total PO Balance Amount : " + totalPOBalance.toFixed(2) + "\n" +
                "Project Balance Amount : " + projectBalance.toFixed(2) + "\n\n" +
                "Total PO Balance Amount cannot be greater than Project Balance Amount."
            );
            return false;
        }
        /* ===== END NEW VALIDATION ===== */    
        
        /* ===== NEW VALIDATION 2: Party Balance vs Grand Total PO Balance ===== */
        var partyBalance = parseBalanceValue($('#balnceAmntSuplr').val());
        if (partyBalance < 0) {
            alert(
                "Validation Failed!\n\n" +
                "Party Balance is in Dr (Debit): " + partyBalance.toFixed(2) + "\n" +
                "Cannot proceed with a negative Party Balance."
            );
            return false;
        }

        if (partyBalance < totalPOBalance) {
            alert(
                "Validation Failed!\n\n" +
                "Party Balance Amount : " + partyBalance.toFixed(2) + "\n" +
                "Total PO Balance Amount : " + totalPOBalance.toFixed(2) + "\n\n" +
                "Party Balance Amount cannot be less than Total PO Balance Amount."
            );
            return false;
        }
        /* ===== END NEW VALIDATION 2 ===== */ 
        
        
        if (boe_no == "") {
            $("#boe_no").focus();
            $("#errstr_boeno").text("! BOE Number is Required");
            $(".errordiv_boeno").show().delay(6000).fadeOut();
            return false;
        } else if (boe_dt == "") {
            $("#boe_dt").focus();
            $("#errstr_boedt").text("! BOE Date is Required");
            $(".errordiv_boedt").show().delay(6000).fadeOut();
            return false;
        } else if (totl_amt_discunt == "0") {
            $("#totl_amt_discunt").focus();
            alert("Amount Can't be Zero!");
            return false;
        }

         
        
        else if (!checked) {
            if (lcDiscId != '') {
            } else {
                $("#errstr_checkbox").text("! At least one checkbox must be selected");
                $(".errordiv_checkbox").show().delay(6000).fadeOut();
                return false;
            }

        }

        /*for (let j = 0; j < atach_img.length; j++) {
            //alert(type_mst.length);
            var type_mstall = type_mst[j];
            var atach_imgall = atach_img[j];
            if (type_mstall.value.trim() === '') {
                $(type_mstall).focus();
                $("#errstr_all").text("! Attachment Required");
                $(".errordiv_all").show().delay(6000).fadeOut();
                return false;
            }
            if (atach_imgall.value.trim() === '') {
                $(atach_imgall).focus();
                $("#errstr_all").text("! Attachment is Required");
                $(".errordiv_all").show().delay(6000).fadeOut();
                return false;
            }
        }*/

        for (let j = 0; j < type_mst.length; j++) {
            var type_mstall = type_mst[j];
            var atach_imgall = atach_img[j];

            if (type_mstall.value.trim() === '') {
                $(type_mstall).focus();
                $("#errstr_all").text("! Type is Required");
                $(".errordiv_all").show().delay(6000).fadeOut();
                return false;
            }

            // Check for corresponding existing image
            var hasExistingImg = existingImgInputs[j] && existingImgInputs[j].value.trim() !== "";

            if (!hasExistingImg && atach_imgall.value.trim() === '') {
                $(atach_imgall).focus();
                $("#errstr_all").text("! Attachment is Required");
                $(".errordiv_all").show().delay(6000).fadeOut();
                return false;
            }
        }
        if (mesg === '') {
            $("#mesg").focus();
            $("#errstr_msg").text("! Message is Required");
            $(".errordiv_msg").show().delay(6000).fadeOut();
            return false;
        }
        
        return true;
    }
</script>
<script>
    $(document).ready(function() {
        $("#boe_no").on("input", function() {
            // Remove spaces
            $(this).val($(this).val().replace(/\s/g, ""));

            let boe_no = $(this).val();

            if (boe_no.length > 0) {
                $.ajax({
                    url: "checkDuplicate.php",
                    type: "POST",
                    data: {
                        action: "checkDuplict",
                        boe_no: boe_no
                    },
                    success: function(response) {
                        let feedback = $("#invNoFeedback");
                        if (response === "duplicate") {
                            feedback.text("Invoice number already exists!");
                            feedback.css("color", "red");
                            $('#sbmt').prop("disabled", true);
                        } else {
                            /*feedback.text("Invoice number is available.");
                            feedback.css("color", "green");*/
                            $("#invNoFeedback").text("");
                            $('#sbmt').prop("disabled", false);
                        }
                    },
                });
            } else {
                $("#invNoFeedback").text("");
            }
        });
    });
</script>
<?php require_once('../../../new_footer.php'); ?>

<!--sailesh-->