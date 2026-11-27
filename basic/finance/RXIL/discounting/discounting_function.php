<?php 
    require_once('../../../auth.php');
    require_once('../../../config.php');
    require_once('../../../workflownotif.php');
    require_once('../../../approvalmatrixfunction.php');
    require_once ('../../../erp_reports/all_activity/function.php');
    date_default_timezone_set('Asia/Kolkata');

    $menulink_url = 'finance/RXIL/discounting/pending_discounting.php';
    $menuid       = getMenuById($con,$menulink_url);
    $session_id   = $_SESSION['ERP_SESS_ID']; 
    $deptid       = getdeptid($con,$session_id); 
    $currentdate  = date('Y-m-d H:i:s'); 
    $ip_address   = $_SERVER['REMOTE_ADDR']; 

    $module          = "Finance";
    $sub_module      = "Bill Discounting";
    $sub_sub_module  = "Discounting";
    $sub_sub_module2 = "Update Discounting";
    $sts_dtls        = "Raised";

    //======= For Insert Data =======
    if (isset($_POST['itemsbmt'])) {
        
        $organ_id     = mysqli_real_escape_string($con, $_POST['organisation']);
        $finacer_id   = mysqli_real_escape_string($con, $_POST['financer']);
        $prj_id       = mysqli_real_escape_string($con, $_POST['project']);
        $subprj_id    = mysqli_real_escape_string($con, $_POST['subproject']);
        $total_amount = mysqli_real_escape_string($con, str_replace(',', '', $_POST['total_amount'])); 
        $credit_days  = mysqli_real_escape_string($con, $_POST['credit_days']);
        $description  = mysqli_real_escape_string($con, $_POST['description']);
        $inv_type     = mysqli_real_escape_string($con, $_POST['invoiceDetails']); 
        $inv_name     = mysqli_real_escape_string($con, $_POST['inv_name']); 
        
        mysqli_begin_transaction($con);

        try {

            // -------------------- Fetch last ID -------------------- 
            $qu = "SELECT id FROM fin_rxil_discounting ORDER BY id DESC LIMIT 1";
            $qu_con = mysqli_query($con, $qu);
            if (!$qu_con) {
                throw new Exception("Error fetching last ID: " . mysqli_error($con));
            }

            $fetch_ser = mysqli_fetch_object($qu_con);
            // Handle case where table is empty (first record)
            $ser_id = ($fetch_ser) ? $fetch_ser->id + 1 : 1; 

            $auto_ser = "DISCREQ00" . $ser_id;

            $limit           = mysqli_real_escape_string($con, str_replace(',', '', $_POST['limit']));
            $limit_used      = mysqli_real_escape_string($con, str_replace(',', '', $_POST['limit_used']));
            $limit_process   = mysqli_real_escape_string($con, str_replace(',', '', $_POST['limit_process']));
            $limit_available = mysqli_real_escape_string($con, str_replace(',', '', $_POST['limit_available']));
            $req_amount      = mysqli_real_escape_string($con, str_replace(',', '', $_POST['req_amount']));
            
            $prjValue     =  mysqli_real_escape_string($con,str_replace(',', '', $_POST['subprj_value']));
            $prjCreditLimitValue     =  mysqli_real_escape_string($con,str_replace(',', '', $_POST['totInprcesAmntSubprjwise']));
            $prjDrCrBalance     =  mysqli_real_escape_string($con,str_replace(',', '', $_POST['sprjDRCRbalance']));
            $prjInprocessValue     =  mysqli_real_escape_string($con,str_replace(',', '', $_POST['totInprcesAmntSubprjwise'])); 
            $prjBalanceValue     =  mysqli_real_escape_string($con,str_replace(',', '', $_POST['subprj_Incvalue']));
            
            $app_status      = '0';
            $stage_no        = '0';
            $approved_by     = '0';

            // -------------------- VALIDATION -------------------- 
            // Note: Ensure strings are cast to float for accurate comparison
            if ((float)$req_amount > (float)$limit_available) {
                throw new Exception("Requested amount cannot exceed available limit!");
            }

            // -------------------- File Upload -------------------- 
            $uploaded_files = [];
            $allowed_extensions = ["jpeg", "jpg", "png", "pdf", "xls", "xlsx", "doc", "docx", "csv"];
            $upload_dir = "bill_discount_uploads/";
            
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

            if(isset($_FILES['attach']['name'])) {
                foreach ($_FILES['attach']['name'] as $key => $file_name) {
                    if ($file_name == "") continue;

                    $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
                    if (!in_array($ext, $allowed_extensions)) {
                        throw new Exception("Invalid file extension: $file_name");
                    }

                    if ($_FILES['attach']['size'][$key] > 2097152) {
                        throw new Exception("File size must be < 2MB ($file_name)");
                    }

                    $new_file_name = time() . "_" . uniqid() . ".$ext";
                    $dest = $upload_dir . $new_file_name;

                    if (!move_uploaded_file($_FILES['attach']['tmp_name'][$key], $dest)) {
                        throw new Exception("Failed uploading $file_name");
                    }
                    $uploaded_files[] = $new_file_name;
                }
            }
            $attachment_paths = implode(",", $uploaded_files);

            // -------------------- Insert MASTER Record -------------------- 
            $insert_query = "INSERT INTO `fin_rxil_discounting`(`discount_req_no`, `organ_id`, `finacer_id`, `prj_id`, `subprj_id`, `invoice_type`, `invoice_name`, `limit`, `limit_used`, `limit_process`, `limit_available`,`prjValue`,`prjCreditLimitValue`,`prjDrCrBalance`,`prjInprocessValue`,`prjBalanceValue`, `request_amount`, `credit_days`, `message`, `attachments`, `created_by`, `created_on`, `status`, `stage`,`approved_by`) VALUES ('$auto_ser','$organ_id','$finacer_id','$prj_id','$subprj_id','$inv_type','$inv_name','$limit','$limit_used','$limit_process','$limit_available','$prjValue','$prjCreditLimitValue','$prjDrCrBalance','$prjInprocessValue', '$prjBalanceValue','$req_amount','$credit_days','$description','$attachment_paths','$session_id','$currentdate','$app_status','$stage_no','$approved_by')";
            
            if (!mysqli_query($con, $insert_query)) { 
                throw new Exception("Master Insert Failed: " . mysqli_error($con));
            }

            $last_id = mysqli_insert_id($con);

            // -------------------- Loop through Invoice Rows --------------------
            if(isset($_POST['inv_no'])){
                foreach ($_POST['inv_no'] as $key => $invoice_val) {
                    
                    $invoice_number = mysqli_real_escape_string($con, $invoice_val);
                    $reqinvamount   = str_replace(',', '', $_POST['reqinvamount'][$key]); 
                    
                    $inprocessamount= mysqli_real_escape_string($con, $_POST['inprocessamount'][$key]); 
                    $paidamount     = mysqli_real_escape_string($con, $_POST['paidamount'][$key]); 
                    $availableamount= mysqli_real_escape_string($con, $_POST['availableamount'][$key]); 
                    
                    // FIX 2: Access challan_dt as array
                    $raw_date = isset($_POST['challan_dt'][$key]) ? $_POST['challan_dt'][$key] : '';
                    $invoice_dt = mysqli_real_escape_string($con, $raw_date);

                    if ((float)$reqinvamount > (float)$availableamount) {
                        throw new Exception("Requested amount cannot exceed Invoice Balance Amount for $invoice_number");
                    }

                    // --- SUPPLIER (Type 1) - Uses JSON Data ---
                    if ($inv_type == 1) {
                        
                        $invc_id          = mysqli_real_escape_string($con, $_POST['invc_id'][$key]); // Access via Key
                        $invc_amount      = mysqli_real_escape_string($con, $_POST['invc_amount'][$key]); 
                        $lc_inprocess_amnt= mysqli_real_escape_string($con, $_POST['lc_inprocess_amnt'][$key]); 
                        $lc_paid_amnt     = mysqli_real_escape_string($con, $_POST['lc_paid_amnt'][$key]); 

                        $json_data = isset($_POST['po_data_json'][$key]) ? $_POST['po_data_json'][$key] : '';
                        
                        if (!empty($json_data)) {
                            $po_data_array = json_decode($json_data, true);
                            
                            if (is_array($po_data_array) && count($po_data_array) > 0) {
                            
                                //---specific POs inside this invoice
                                foreach ($po_data_array as $po_row) {
                                    
                                    $po_id        = mysqli_real_escape_string($con, $po_row['po_id']);
                                    $po_no        = mysqli_real_escape_string($con, $po_row['po_no']);
                                    $po_uniq_id   = mysqli_real_escape_string($con, $po_row['po_uniq_id']);
                                    $prjdisptch_uniq_id = mysqli_real_escape_string($con, $po_row['prjdisptch_uniq_id']);
                                    
                                    $po_amount    = mysqli_real_escape_string($con, str_replace(',', '', $po_row['po_amount']));
                                    $trade_amount = mysqli_real_escape_string($con, str_replace(',', '', $po_row['po_trade_amount']));
                                    $po_inprocess = mysqli_real_escape_string($con, str_replace(',', '', $po_row['in_process']));
                                    $po_paid      = mysqli_real_escape_string($con, str_replace(',', '', $po_row['paid']));
                                    $po_balance   = mysqli_real_escape_string($con, str_replace(',', '', $po_row['balance']));
                                    $req_val      = mysqli_real_escape_string($con, str_replace(',', '', $po_row['amount'])); 
                                    
                                    if ((float)$req_val > (float)$po_balance) {
                                        throw new Exception("Requested amount cannot exceed Balance for $po_no");
                                    }

                                    // Insert into Details Table
                                    $sql_details = "INSERT INTO `fin_rxil_discounting_details`(`discounting_id`, `invoice_type`, `invoice_name`, `invoice_no`, `amount`, `total_amount`, `invc_amount`, `po_no`, `invoice_dt`, `po_id`, `po_uniq_id`, `prjdisptch_uniq_id`, `po_inprocess`, `po_paid`, `po_balance`, `po_amount`, `trade_amount`, `inprocessamount`, `paidamount`, `availableamount`, `lc_inprocess_amnt`, `lc_paid_amnt`, `reqinvamount`, `status`) VALUES ('$last_id','$inv_type','$inv_name','$invoice_number','$req_val','$total_amount','$invc_amount','$po_no','$invoice_dt','$po_id','$po_uniq_id','$prjdisptch_uniq_id','$po_inprocess','$po_paid','$po_balance','$po_amount','$trade_amount','$inprocessamount','$paidamount','$availableamount','$lc_inprocess_amnt','$lc_paid_amnt','$reqinvamount','0')";
                                    
                                    if (!mysqli_query($con, $sql_details)) {
                                        throw new Exception("Supplier Details Insert Failed: " . mysqli_error($con));
                                    }

                                    mysqli_query($con,"INSERT INTO fin_lc_rxil_report (discounting_id,`type`,trader,inv_no,inv_dt,inv_id,org_id,sup_id,po_no,po_id,po_amnt,invc_amnt,trd_lc_amnt,inprcs_amnt,paid_amnt,pndg_amnt,raisd_amnt,balance_amnt,po_inprcs,po_paid,po_blnc,`status`) VALUES('$last_id','1','RXIL','$invoice_number','$invoice_dt','$invc_id','$organ_id','$inv_name','$po_no','$po_id','$po_amount','$invc_amount','$trade_amount','$inprocessamount','$paidamount','0.00','$req_val','$availableamount','$po_inprocess','$po_paid','$po_balance','1')");
                                }
                            }
                        }
                    } else {
                        // --- Vendor / Transporter Mode (No POs) ---
                        $type_dtls = ($inv_type == '2') ? "Vendor" : "Transporter";
                        
                        // FIX 3: Get invoice amount from POST, not $po_row
                        $inv_amount_vendor = mysqli_real_escape_string($con, str_replace(',', '', $_POST['amount'][$key]));
                        
                        $sql_details = "INSERT INTO `fin_rxil_discounting_details`(`discounting_id`, `invoice_type`, `invoice_name`, `invoice_no`, `amount`, `total_amount`, `invc_amount`, `inprocessamount`, `paidamount`, `availableamount`, `lc_inprocess_amnt`, `lc_paid_amnt`, `reqinvamount`, `status`) VALUES ('$last_id','$inv_type','$inv_name','$invoice_number','$reqinvamount','$total_amount','$inv_amount_vendor','$inprocessamount','$paidamount','$availableamount','0','0','$reqinvamount','0')";
                        
                        if (!mysqli_query($con, $sql_details)) {
                            throw new Exception($type_dtls . " Details Insert Failed: " . mysqli_error($con));
                        }
                    }
                }
            }

            // -------------------- Insert History -------------------- 
            $histry_qry = mysqli_query($con, "INSERT INTO `fin_rxil_discounting_history` (`discounting_id`, `approved_by`, `status`, `app_status`, `stage_no`, `message`, `stage_remark`, `created_on`, `ip_addrs`) VALUES ('$last_id','$session_id','0','$app_status','$stage_no','$description','Request Raised','$currentdate','$ip_address') ");

            if (!$histry_qry) {
                throw new Exception("Error inserting history: " . mysqli_error($con));
            }

            //---------------- notification ----------------
            $histrytable       = "fin_rxil_discounting_history"; //- history table 
            $history_fornid    = "discounting_id";
            $histry_act_status = 'app_status'; //= history table where aproval_status status store
            $stagenocol        = "stage_no"; //- history table stage no
            $histry_apvlid     = "approved_by"; //= history table aproval_status by id

            $employeeid = getapprover($con, $menuid, $stage_no, $app_status, $prj_id, $subprj_id, $deptid, $total_amount,$session_id,$histrytable,$history_fornid,$last_id,$histry_act_status,$stagenocol,$histry_apvlid,$organ_id);

            $approver_ids = explode(',', $employeeid);

            $notificationmsg = "RXIL Discounting Request No.- " . $auto_ser . " and Amount " . $total_amount . " is  Raised By " . $_SESSION['ERP_SESS_FULLNAME'] . " and is Pending for Approval from your Side";

                
            foreach ($approver_ids as $approver_id) {
                saveNotice($con, $last_id, "RXIL Discounting Request", "", $menulink_url, "", $notificationmsg, $approver_id, $session_id, $currentdate);
            }
            //---------------- notification end-------
            //--- Activity logg
            $module_dtls = "finance/RXIL/discounting/discounting_view.php?id=" . $id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $session_id, $sub_sub_module, $sub_sub_module2);
            
            // --- COMMIT TRANSACTION ---
            mysqli_commit($con);
            echo "<script>alert('Discounting Request Added Successfully!'); window.location.href='mng_discounting.php';</script>";

        } catch (Exception $e) {
            // --- ROLLBACK TRANSACTION ---
            mysqli_rollback($con);
            // Display specific error for debugging (Remove the generic alert if you want to see the real error)
            echo "<script>alert('Error: " . addslashes($e->getMessage()) . "'); window.location.replace('mng_discounting.php');</script>";
        }
    }
    

//For approve
if (isset($_POST['action'])) {
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $url = 'finance/RXIL/discounting/pending_discounting.php';
    $menuid = $_POST['menu_id'];
    $msg = mysqli_escape_string($con, $_POST['msg']);
    $parent_id = $_POST['discount_id'];
    $approval_date = date("Y-m-d H:i:s");
    $emp_name = $_SESSION['ERP_SESS_ID'];
    $stage_no = $_POST['stageno'];
    $apval_status = $_POST['status'];
    $rate = $_POST['req_amnt'];
    $ip_address = $_SERVER['REMOTE_ADDR'];

    $main_table = "fin_rxil_discounting";
    $details_table = "fin_rxil_discounting_history";
    $approve = "app_status";
    $refidcol = "discounting_id";
    $approvercol = "approved_by";

    $resultdatas = getapprovaldetails($con, $menuid, $stage_no, $rate, $parent_id, $apval_status, $details_table, $refidcol, $approvercol, $approve);

    $nstatus = $resultdatas[0]; // Status for main table 
    $custage = $resultdatas[1]; // Stage no for main table 
    $apstatus = $resultdatas[2]; // Status for history table
    $remark = $resultdatas[3]; // Remark for history table
    $apprvstageno = $resultdatas[4]; // Stage no for history table
    // All Activity Details Santosh
    if ($nstatus == 1) {
        $sts_dtls = "Final Approval"; // put action status details
        $sub_sub_module2 = "Discounting View";
        $module_dtls = "finance/RXIL/discounting/discounting_view.php?id=" . $parent_id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
    } else {
        $sts_dtls = "Approved"; // put action status details
        $sub_sub_module2 = "Discounting View";
        $module_dtls = "finance/RXIL/discounting/discounting_view.php?id=" . $parent_id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
    }
    // End

    // Update Main Table
    if ($main_table != "" && $approve != "") {
        //$update_query = "UPDATE `$main_table` SET `status`='$nstatus', `stage`='$custage', `limit_used`='$rate' WHERE id = '$parent_id'";
        $update_query = "UPDATE `$main_table` SET `status`='$nstatus', `stage`='$custage', `approved_by`='$sessionid' WHERE id = '$parent_id'";
        $sqldt = mysqli_query($con, $update_query);

        $update_discdetail = mysqli_query($con, "UPDATE `fin_rxil_discounting_details` SET `status`='$nstatus' WHERE `discounting_id`='$parent_id'");

        if ($sqldt) {
            $created_at = date('Y-m-d H:i:s');
            $insert_query = "INSERT INTO `$details_table` (`discounting_id`, `approved_by`, `app_status`, `stage_no`, `message`, `stage_remark`, `created_on`, `ip_addrs`) 
                            VALUES ('$parent_id', '$sessionid', '$apstatus', '$apprvstageno', '$msg', '$remark', '$created_at', '$ip_address')";
            $sql_query = mysqli_query($con, $insert_query);

            if ($sql_query) {
                $url = 'finance/RXIL/discounting/pending_discounting.php';
                $menuid = getMenuById($con, $url);
                $rqt_dtls = mysqli_query($con, "SELECT `id`, `status`, `created_by`, `request_amount`, `discount_req_no`, `stage`,`organ_id` FROM `$main_table` WHERE `id` = '$parent_id'");
                $rqt_red = mysqli_fetch_object($rqt_dtls);
                $orgn_id = $rqt_red->organ_id;
                $status = $rqt_red->status;
                $created_by = $rqt_red->created_by;
                $amount = $rqt_red->request_amount;
                $discount_no = $rqt_red->discount_req_no;
                $stage_num = $rqt_red->stage;
                $project_id = '';
                $subproj_id = '';
                $deptid = getdeptid($con, $created_by);
                $emp_dtls = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id = $sessionid");
                $emp_created = mysqli_fetch_object($emp_dtls);
                $created_nm = $emp_created->fullname;

                $emp_id_dtls = getapprover($con, $menuid, $stage_num, $status, $project_id, $subproj_id, $deptid, $amount, $created_by, $orgn_id);
                $notificationmsg = "Discount Req No.: $discount_no Approved By: $created_nm. Now Pending For Approval On Your Side. Kindly Check it.";

                saveNotice($con, $parent_id, "Discount", '', "finance/RXIL/discounting/discounting_view.php?id=$parent_id", $amount, $notificationmsg, $emp_id_dtls, $sessionid, $approval_date);
                echo 1;
            } else {
                echo 2;
            }
        } else {
            echo 2;
        }
    }
}

//For recheck
if (isset($_POST['actionrecheck'])) {
    // echo "<pre>";print_r($_POST);exit;
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $url = 'finance/RXIL/discounting/pending_discounting.php';
    $menuid = $_POST['menu_id'];
    $msg = mysqli_escape_string($con, $_POST['msg']);
    $parent_id = $_POST['discount_id'];
    $approval_date = date("Y-m-d H:i:s");
    $emp_name = $_SESSION['ERP_SESS_ID'];
    $stage_no = $_POST['stageno'];
    $apval_status = $_POST['status'];
    $rate = $_POST['req_amnt'];
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $main_table = "fin_rxil_discounting";
    $details_table = "fin_rxil_discounting_history";
    $approve = "app_status";
    $refidcol = "discounting_id";
    $approvercol = "approved_by";

    // Update Main Table
    if ($main_table != "" && $approve != "") {
        //$update_query = "UPDATE `$main_table` SET `status`='3',`stage`='$stage_no' WHERE id = " . $parent_id . "";
        $update_query = "UPDATE `$main_table` SET `status`='3',`stage`='$stage_no', `approved_by`='$sessionid' WHERE id = " . $parent_id . "";
        $sqldt = mysqli_query($con, $update_query);

        $update_discdetail = mysqli_query($con, "UPDATE `fin_rxil_discounting_details` SET `status`='3' WHERE `discounting_id`='$parent_id'");

        if ($sqldt) {
            $created_at = date('Y-m-d H:i:s');
            $insert_query = "INSERT INTO `$details_table` (`discounting_id`, `approved_by`, `app_status`, `stage_no`, `message`,`stage_remark`, `created_on`, `ip_addrs`) 
                            VALUES ('$parent_id', '$sessionid', '3', '$stage_no', '$msg','Recheck', '$created_at', '$ip_address')";


            $sql_query = mysqli_query($con, $insert_query);
            // All Activity Details Santosh
            $sts_dtls = "Rechecked"; // put action status details
            $sub_sub_module2 = "Discounting View";
            $module_dtls = "finance/RXIL/discounting/discounting_view.php?id=" . $parent_id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
            // End
            if ($sql_query) {
                $rqt_dtls = mysqli_query($con, "SELECT `id`, `status`, `created_by`, `request_amount`, `discount_req_no`, `stage` FROM `$main_table` WHERE `id` = '$parent_id' AND `status`='3'");

                $rqt_red = mysqli_fetch_object($rqt_dtls);

                $status = $rqt_red->status;
                $created_by = $rqt_red->created_by;
                $amount = $rqt_red->request_amount;
                $discount_no = $rqt_red->discount_req_no;
                $stage_num = $rqt_red->stage;

                $deptid = getdeptid($con, $created_by);
                $emp_dtls = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id = $sessionid");
                $emp_created = mysqli_fetch_object($emp_dtls);
                $created_nm = $emp_created->fullname;

                $requestbydtls = mysqli_query($con, "SELECT `created_by` FROM `fin_rxil_discounting` WHERE `id`='" . $parent_id . "'");
                $requestby = mysqli_fetch_object($requestbydtls);
                $requestbyid = $requestby->created_by;
                $notificationmsg = "Discount Req No.: $discount_no Rechecked By: $created_nm";

                saveNotice($con, $parent_id, "Discount", '', "finance/RXIL/discounting/mng_discounting.php?discount_type=recheck", $amount, $notificationmsg, $requestbyid, $sessionid, $approval_date);
                echo 1;
            } else {
                echo 2;
            }
        } else {
            echo 2;
        }
    }
}

//For reject
if (isset($_POST['actioncancel'])) {
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $url = 'finance/RXIL/discounting/pending_discounting.php';
    $menuid = $_POST['menu_id'];
    $msg = mysqli_escape_string($con, $_POST['msg']);
    $parent_id = $_POST['discount_id'];
    $approval_date = date("Y-m-d H:i:s");
    $emp_name = $_SESSION['ERP_SESS_ID'];
    $stage_no = $_POST['stageno'];
    $apval_status = $_POST['status'];
    $rate = $_POST['req_amnt'];
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $main_table = "fin_rxil_discounting";
    $details_table = "fin_rxil_discounting_history";
    $approve = "app_status";
    $refidcol = "discounting_id";
    $approvercol = "approved_by";

    // Update Main Table
    if ($main_table != "" && $approve != "") {
        //$update_query = "UPDATE `$main_table` SET `status`='6',`stage`='$stage_no' WHERE id = " . $parent_id . "";
        
        $update_query = "UPDATE `$main_table` SET `status`='6',`stage`='$stage_no', `approved_by`='$sessionid' WHERE id = " . $parent_id . "";
        $sqldt = mysqli_query($con, $update_query);

        $update_discdetail = mysqli_query($con, "UPDATE `fin_rxil_discounting_details` SET `status`='6' WHERE `discounting_id`='$parent_id'");

        if ($sqldt) {
            $created_at = date('Y-m-d H:i:s');
            $insert_query = "INSERT INTO `$details_table` (`discounting_id`, `approved_by`, `app_status`, `stage_no`, `message`,`stage_remark`, `created_on`, `ip_addrs`) 
                            VALUES ('$parent_id', '$sessionid', '6', '$stage_no', '$msg','Reject', '$created_at', '$ip_address')";

            $sql_query = mysqli_query($con, $insert_query);
            // All Activity Details Santosh
            $sts_dtls = "Rejected"; // put action status details
            $sub_sub_module2 = "Discounting View";
            $module_dtls = "finance/RXIL/discounting/discounting_view.php?id=" . $parent_id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
            // End
            if ($sql_query) {
                $rqt_dtls = mysqli_query($con, "SELECT `id`, `status`, `created_by`, `request_amount`, `discount_req_no`, `stage` FROM `$main_table` WHERE `id` = '$parent_id' AND `status`='6'");
                $rqt_red = mysqli_fetch_object($rqt_dtls);

                $status = $rqt_red->status;
                $created_by = $rqt_red->created_by;
                $amount = $rqt_red->request_amount;
                $discount_no = $rqt_red->discount_req_no;
                $stage_num = $rqt_red->stage;

                $deptid = getdeptid($con, $created_by);
                $emp_dtls = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id = $sessionid");
                $emp_created = mysqli_fetch_object($emp_dtls);
                $created_nm = $emp_created->fullname;

                $requestbydtls = mysqli_query($con, "SELECT `created_by` FROM `fin_rxil_discounting` WHERE `id`='" . $parent_id . "'");
                $requestby = mysqli_fetch_object($requestbydtls);
                $requestbyid = $requestby->created_by;
                $notificationmsg = "Discount Req No.: $discount_no Cancelled By: $created_nm";

                saveNotice($con, $parent_id, "Discount", '', "finance/RXIL/discounting/pending_discounting.php", $amount, $notificationmsg, $requestbyid, $sessionid, $approval_date);
                echo 1;
            } else {
                echo 2;
            }
        } else {
            echo 2;
        }
    }
}

//For Hold
if (isset($_POST['actionhold'])) {
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $url = 'finance/RXIL/discounting/pending_discounting.php';
    $menuid = $_POST['menu_id'];
    $msg = mysqli_escape_string($con, $_POST['msg']);
    $hold_days = $_POST['holdDays'];
    $parent_id = $_POST['discount_id'];
    $approval_date = date("Y-m-d H:i:s");
    $emp_name = $_SESSION['ERP_SESS_ID'];
    $stage_no = $_POST['stageno'];
    $apval_status = $_POST['status'];
    $rate = $_POST['req_amnt'];
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $main_table = "fin_rxil_discounting";
    $details_table = "fin_rxil_discounting_history";
    $approve = "app_status";
    $refidcol = "discounting_id";
    $approvercol = "approved_by";

    // Update Main Table
    if ($main_table != "" && $approve != "") {
        //$update_query = "UPDATE `$main_table` SET `status`='4',`stage`='$stage_no' WHERE id = " . $parent_id . "";
        $update_query = "UPDATE `$main_table` SET `status`='4',`stage`='$stage_no',`approved_by`='$sessionid' WHERE id = " . $parent_id . "";
        $sqldt = mysqli_query($con, $update_query);

        $update_discdetail = mysqli_query($con, "UPDATE `fin_rxil_discounting_details` SET `status`='4' WHERE `discounting_id`='$parent_id'");

        if ($sqldt) {
            $created_at = date('Y-m-d H:i:s');
            $hold_end_date = date('Y-m-d', strtotime("+" . $hold_days . " days"));
            $insert_query = "INSERT INTO `$details_table` (`discounting_id`, `approved_by`, `app_status`, `stage_no`, `message`,`stage_remark`,`hold_days`,`hold_end_date`, `created_on`, `ip_addrs`) 
                            VALUES ('$parent_id', '$sessionid', '4', '$stage_no', '$msg','Hold','$hold_days','$hold_end_date', '$created_at', '$ip_address')";

            $sql_query = mysqli_query($con, $insert_query);
            // All Activity Details Santosh
            $sts_dtls = "Hold"; // put action status details
            $sub_sub_module2 = "Discounting View";
            $module_dtls = "finance/RXIL/discounting/discounting_view.php?id=" . $parent_id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid,  $sub_sub_module, $sub_sub_module2);
            // End
            if ($sql_query) {
                $rqt_dtls = mysqli_query($con, "SELECT `id`, `status`, `created_by`, `request_amount`, `discount_req_no`, `stage` FROM `$main_table` WHERE `id` = '$parent_id' AND `status`='4'");
                $rqt_red = mysqli_fetch_object($rqt_dtls);

                $status = $rqt_red->status;
                $created_by = $rqt_red->created_by;
                $amount = $rqt_red->request_amount;
                $discount_no = $rqt_red->discount_req_no;
                $stage_num = $rqt_red->stage;

                $deptid = getdeptid($con, $created_by);
                $emp_dtls = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id = $sessionid");
                $emp_created = mysqli_fetch_object($emp_dtls);
                $created_nm = $emp_created->fullname;

                $requestbydtls = mysqli_query($con, "SELECT `created_by` FROM `fin_rxil_discounting` WHERE `id`='" . $parent_id . "'");
                $requestby = mysqli_fetch_object($requestbydtls);
                $requestbyid = $requestby->created_by;
                $notificationmsg = "Discount Req No.: $discount_no Hold By: $created_nm";

                saveNotice($con, $parent_id, "Discount", '', "finance/RXIL/discounting/discounting_view.php?id=" . $parent_id . " ", $amount, $notificationmsg, $requestbyid, $sessionid, $approval_date);
                echo 1;
            } else {
                echo 2;
            }
        } else {
            echo 2;
        }
    }
}

//for release
if (isset($_POST['actionrelease'])) {
    // echo "<pre>";print_r($_POST);exit;
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $url = 'finance/RXIL/discounting/pending_discounting.php';
    $menuid = $_POST['menu_id'];
    $msg = mysqli_escape_string($con, $_POST['msg']);
    $hold_days = $_POST['holdDays'];
    $parent_id = $_POST['discount_id'];
    $approval_date = date("Y-m-d H:i:s");
    $emp_name = $_SESSION['ERP_SESS_ID'];
    $stage_no = $_POST['stageno'];
    $apval_status = $_POST['status'];
    $rate = $_POST['req_amnt'];
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $main_table = "fin_rxil_discounting";
    $details_table = "fin_rxil_discounting_history";
    $approve = "app_status";
    $refidcol = "discounting_id";
    $approvercol = "approved_by";

    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid = mysqli_fetch_object($recordetails);
    $approveparent_id = $getrecid->id;

    $cashstatus = Checkcashstatus($con, $menuid);
    $recordetails = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getrecid = mysqli_fetch_object($recordetails);
    $approveparent_id = $getrecid->id;

    if ($cashstatus == '0') {
        $approval_dtls = mysqli_query($con, "SELECT `id`,`stage_no`,`stage` FROM module_approval_matrix_details WHERE parent_id = '" . $approveparent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
        $getstage_details = mysqli_fetch_object($approval_dtls);
        $stage_name = $getstage_details->stage;
    } else {
        $approval_dtls = mysqli_query($con, "SELECT `id`,`stage_no`,`stage` FROM module_approval_matrix_details WHERE '$rate' BETWEEN min_amt AND max_amt AND parent_id = '" . $approveparent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
        $getstage_details = mysqli_fetch_object($approval_dtls);
        $stage_name = $getstage_details->stage;
    }

    $parallel_dtls = mysqli_query($con, "SELECT `id`,`is_parallel` FROM module_approval_matrix_details WHERE parent_id = '" . $approveparent_id . "' AND stage_no > '" . $stage_no . "' ORDER BY stage_no ASC LIMIT 1");
    $get_parallel_details = mysqli_fetch_object($parallel_dtls);
    $is_parallel = $get_parallel_details->is_parallel;

    // Update Main Table
    if ($main_table != "" && $approve != "") {
        if ($stage_no == 0) {
            //$update_query = "UPDATE `$main_table` SET `status`='0',`stage`='$stage_no' WHERE id = " . $parent_id . "";
            $update_query = "UPDATE `$main_table` SET `status`='0',`stage`='$stage_no', `approved_by`='$sessionid' WHERE id = " . $parent_id . "";

            $update_discdetail = mysqli_query($con, "UPDATE `fin_rxil_discounting_details` SET `status`='0' WHERE `discounting_id`='$parent_id'");
        } else {
            //$update_query = "UPDATE `$main_table` SET `status`='2' WHERE id = " . $parent_id . "";
            $update_query = "UPDATE `$main_table` SET `status`='2', `approved_by`='$sessionid' WHERE id = " . $parent_id . "";
            
            $update_discdetail = mysqli_query($con, "UPDATE `fin_rxil_discounting_details` SET `status`='2' WHERE `discounting_id`='$parent_id'");
        }
        $sqldt = mysqli_query($con, $update_query);

        if ($sqldt) {
            $created_at = date('Y-m-d H:i:s');
            if ($stage_no == 0) {
                if ($is_parallel == '1') {
                    $insert_query = "INSERT INTO `$details_table` (`discounting_id`, `approved_by`, `app_status`, `stage_no`, `message`,`hold_days`,`hold_end_date`,`stage_remark`, `created_on`, `ip_addrs`) 
                            VALUES ('$parent_id', '$sessionid', '95', '$stage_no', '$msg','0','0000-00-00','Release', '$created_at', '$ip_address')";
                } else {
                    $insert_query = "INSERT INTO `$details_table` (`discounting_id`, `approved_by`, `app_status`, `stage_no`, `message`,`hold_days`,`hold_end_date`,`stage_remark`, `created_on`, `ip_addrs`) 
                            VALUES ('$parent_id', '$sessionid', '95', '$stage_no', '$msg','0','0000-00-00','Release', '$created_at', '$ip_address')";
                }
            } else {
                if ($is_parallel == '1') {
                    $insert_query = "INSERT INTO `$details_table` (`discounting_id`, `approved_by`, `app_status`, `stage_no`, `message`,`hold_days`,`hold_end_date`,`stage_remark`, `created_on`, `ip_addrs`) 
                            VALUES ('$parent_id', '$sessionid', '95', '$stage_no', '$msg','0','0000-00-00','Release', '$created_at', '$ip_address')";
                } else {
                    $insert_query = "INSERT INTO `$details_table` (`discounting_id`, `approved_by`, `app_status`, `stage_no`, `message`,`hold_days`,`hold_end_date`,`stage_remark`, `created_on`, `ip_addrs`) 
                            VALUES ('$parent_id', '$sessionid', '95', '$stage_no', '$msg','0','0000-00-00','Release', '$created_at', '$ip_address')";
                }
            }

            $sql_query = mysqli_query($con, $insert_query);
            // All Activity Details Santosh
            $sts_dtls = "Released"; // put action status details
            $sub_sub_module2 = "Discounting View";
            $module_dtls = "finance/RXIL/discounting/discounting_view.php?id=" . $parent_id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid,  $sub_sub_module, $sub_sub_module2);
            // End
            if ($sql_query) {
                $expnmsg_sql =  "UPDATE $details_table SET app_status ='96'  WHERE discounting_id = '" . $parent_id . "' AND app_status= 4";
                $sql_query5 = mysqli_query($con, $expnmsg_sql);

                $rqt_dtls = mysqli_query($con, "SELECT `id`, `status`, `created_by`, `request_amount`, `discount_req_no`, `stage` FROM `$main_table` WHERE `id` = '$parent_id' AND `status`='4'");
                $rqt_red = mysqli_fetch_object($rqt_dtls);

                $status = $rqt_red->status;
                $created_by = $rqt_red->created_by;
                $amount = $rqt_red->request_amount;
                $discount_no = $rqt_red->discount_req_no;
                $stage_num = $rqt_red->stage;

                $deptid = getdeptid($con, $created_by);
                $emp_dtls = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE id = $sessionid");
                $emp_created = mysqli_fetch_object($emp_dtls);
                $created_nm = $emp_created->fullname;

                $requestbydtls = mysqli_query($con, "SELECT `created_by` FROM `fin_rxil_discounting` WHERE `id`='" . $parent_id . "'");
                $requestby = mysqli_fetch_object($requestbydtls);
                $requestbyid = $requestby->created_by;
                $notificationmsg = "Discount Req No.: $discount_no Hold By: $created_nm";

                saveNotice($con, $parent_id, "Discount", '', "finance/RXIL/discounting/discounting_view.php?id=" . $parent_id . " ", $amount, $notificationmsg, $requestbyid, $sessionid, $approval_date);
                echo 1;
            } else {
                echo 2;
            }
        } else {
            echo 2;
        }
    }
}

?>


