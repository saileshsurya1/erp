<?php 
    require_once('../../auth.php');
    require_once('../../config.php');
    include('../../workflownotif.php');
    include('../../approvalmatrixfunction.php');


if ($_POST['action'] == 'approved') {
    $parent_id   = $_POST['rowid']; //id fin_statement_preview
    $reqaprvlmsg = mysqli_real_escape_string($con,$_POST['reqaprvlmsg']);
    $action      = $_POST['action'];
    $stat_msg_by = $_SESSION['ERP_SESS_ID'];
    $created_on  = date('Y-m-d H:i:s');
    $ipaddress   = $_SERVER['REMOTE_ADDR'];
    $menuid      = $_POST['menuid'];
    $stageno     = $_POST['stageno']; // current stage
    $status      = $_POST['status']; // current status
    $request_amount = '';
    $main_table     = "fin_statement_preview";
    $details_table  = "bnkimp_req_aprvl_msg";
    $approve        = "req_status";
    $refidcol       = "request_id"; // parent id coulmn name in approval details table
    $approvercol    = "stat_msg_by";// approved by column name in approval details table
    $project_id     = "";
    $subproj_id     = "";
    $imprt_query    = mysqli_query($con,"SELECT `upload_by`,`orgnstn_id` FROM `fin_statement_preview` WHERE `id` ='" . $parent_id . "'");
    $imprt_get      =  mysqli_fetch_object($imprt_query);
    $created_by     = $imprt_get->upload_by;
    $orgn_id        = $imprt_get->orgnstn_id;
    $deptid         = getdeptid($con, $created_by);
    $resultdatas    = getapprovaldetails($con,$menuid,$stageno,$request_amount='',$parent_id,$status,$details_table,$refidcol,$approvercol,$approve,$project_id,$subproj_id,$deptid,$created_by,$orgn_id);
    $nstatus      = $resultdatas[0];//status  for main table
    $custage      = $resultdatas[1];// stage no for main table
    $apstatus     = $resultdatas[2];//status for history table
    $remark       = $resultdatas[3];//remark for history table
    $apprvstageno = $resultdatas[4];//stage no for history table
    //$apprvgroupid = $resultdatas[5];//group id for history table
    mysqli_begin_transaction($con);
        try{
          $updstat = mysqli_query($con, "UPDATE `fin_statement_preview` SET `current_aprvl_stage` = '" . $custage . "',`is_approved`='" . $nstatus . "' WHERE `id`='" . $parent_id . "'");
          if (!$updstat) throw new Exception("Main table update failed.");
          $detailssql = mysqli_query($con, "INSERT INTO bnkimp_req_aprvl_msg( `request_id`, `reqaprvlmsg`, `hold_days`, `created_on`, `stat_msg_by`, `stage_remark`, `reqaprvstg`,`hold_end_date`,`req_status`,`ipaddress`) VALUES('$parent_id','$reqaprvlmsg','0','$created_on','$stat_msg_by','$remark','$apprvstageno','0000-00-00','$apstatus','$ipaddress')");
          if (!$detailssql) throw new Exception("Histrory table update failed.");
          if($nstatus == '1'){
            $prvw_id = $parent_id;
            $updtqr = mysqli_query($con, "UPDATE `fin_statement_preview` SET `is_approved`='1' WHERE `id`='".$prvw_id."'");
            if (!$updtqr) throw new Exception("Update fin_statement_preview failed.");
            $check_existing = mysqli_query($con, "SELECT * FROM `fin_banking_imports` WHERE `preview_id` = '".$prvw_id."'");
            if (mysqli_num_rows($check_existing) > 0) throw new Exception("Banking import already exists for preview_id: $prvw_id");
            
                //-----rani ============27-10-2024=======================
                $checkDuplicate = mysqli_query($con, "SELECT `id` FROM `fin_statement_details` WHERE `preview_id` = '" . (int)$prvw_id . "' AND `duplicate_type` != 0");
                if (!$checkDuplicate) {
                    throw new Exception(
                        "Duplicate status/type check failed: " . mysqli_error($con)
                    );
                }
                
                if (mysqli_num_rows($checkDuplicate) > 0) {
    
                    // STEP 3: Insert duplicate fin_dup_statement_preview
                    $duplicatePreviewInsert = mysqli_query($con, "INSERT INTO `fin_dup_statement_preview`
                        (`original_previewid`,`orgnstn_id`,`bnkacc_id`,`bank_account_number`,`upload_by`,`upload_dt`,`upload_file`)
                        SELECT `id`,`orgnstn_id`,`bnkacc_id`,`bank_account_number`,`upload_by`,`upload_dt`,`upload_file`FROM `fin_statement_preview`WHERE `id` = '" . (int)$prvw_id . "'");
    
                    if (!$duplicatePreviewInsert) {
                        throw new Exception(
                            "Duplicate preview insert failed: " . mysqli_error($con)
                        );
                    }
    
                    $duplicatePreviewId = mysqli_insert_id($con);
                    $dupUniqueId = 'BUDUP-' . $duplicatePreviewId;
    
                    $getCreatedBy = mysqli_query($con, "SELECT `upload_by` FROM `fin_statement_preview`WHERE `id` = '" . (int)$prvw_id . "'");
                    if (!$getCreatedBy) {
                        throw new Exception("Created by query failed: " . mysqli_error($con));
                    }
    
                    $createdByData = mysqli_fetch_assoc($getCreatedBy);
                    $created_by = (int)$createdByData['upload_by'];
    
    
                    // STEP 5: Get project and sub-project
                    $getprojsubproj = mysqli_query($con, "SELECT x.prj_id AS project_id,x.subprj_id AS subproject_id
                        FROM hr_employee_service_register x
                        LEFT JOIN mstr_emp y ON ((x.ref_id = 0 AND x.emp_name = y.id) OR (x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id)) WHERE y.id = '" . $created_by . "' LIMIT 1");
    
                    if (!$getprojsubproj) {
                        throw new Exception(
                            "Employee service register query failed: " . mysqli_error($con)
                        );
                    }
    
                    $empServiceData = mysqli_fetch_assoc($getprojsubproj);
                    $project_id    = (int)($empServiceData['project_id'] ?? 0);
                    $subproject_id = (int)($empServiceData['subproject_id'] ?? 0);
        
                    // Update the unique ID
                    $updateDupUniqueId = mysqli_query($con, "UPDATE `fin_dup_statement_preview`
                        SET
                            `req_no` = '" . mysqli_real_escape_string($con, $dupUniqueId) . "',
                            `project_id` = '" . $project_id . "',
                            `subproject_id` = '" . $subproject_id . "' WHERE `id` = '" . (int)$duplicatePreviewId . "'");
                    if (!$updateDupUniqueId) {
                        throw new Exception(
                            "Duplicate unique ID update failed: " . mysqli_error($con)
                        );
                    }
    
                    $req_no = $dupUniqueId; 
    
                    // STEP 1: insert in to fin_duplicate_statement_details
                    $duplicateInsert = mysqli_query($con,"INSERT INTO `fin_duplicate_statement_details`
                        (`preview_id`,`dup_preview_id`,`transac_dt`,`pr_num`,`account_num`,`transac_type`,`transac_amt`,`payee_name`,`dscrptn`,`reference`,`closing_balance`, `duplicate_type`)
                        SELECT `preview_id`,  '" . (int)$duplicatePreviewId . "',`transac_dt`,`pr_num`,`account_num`,`transac_type`,`transac_amt`,`payee_name`,`dscrptn`,`reference`,`closing_balance`,`duplicate_type`
                        FROM `fin_statement_details` WHERE `preview_id` = '" . (int)$prvw_id . "'
                        AND `duplicate_type` != 0"
                    );
                    if (!$duplicateInsert) {
                        throw new Exception(
                            "Duplicate statement insert failed: " . mysqli_error($con)
                        );
                    }
    
                    // STEP 4: Insert approval records into fin_duplicate_stat_details_approval.
                    $ip_address = $_SERVER['REMOTE_ADDR'];
                    $sessionid    = $_SESSION['ERP_SESS_ID'];
                    $message = "Statement imported successfully.";
                 
                    $approvalInsert = mysqli_query($con, "INSERT INTO `fin_duplicate_stat_details_approval`(`dup_stat_id`, `appr_status`,`stage_no`,`stage_remark`,`msg`,`act_prsn`,`act_time`,`ip_add`,`group_id`)
                        VALUES ('$duplicatePreviewId','0','0','Raised','$message','$sessionid','$created_on','$ip_address','1')");  
    
                    if (!$approvalInsert) {
                        throw new Exception(
                            "Duplicate approval insert failed: " . mysqli_error($con)
                        );
                    }
                    
                    $requestQuery = mysqli_query($con, "SELECT upload_by FROM fin_dup_statement_preview WHERE id = '" . (int)$duplicatePreviewId . "'LIMIT 1");
                    $requestData = mysqli_fetch_object($requestQuery);
    
                    $requestbyid    = $requestData->upload_by;
                    $last_id        = mysqli_insert_id($con);  
                    $sessionid      = $_SESSION['ERP_SESS_ID']; 
                    $approval_date  = date("Y-m-d H:i:s");
                    $lo_type        = 'my'; 
    
                    $notificationmsg = "Bu Finance Duplicate Statement Upload For (Request No: ".$req_no.") is Raised  By ".$_SESSION['ERP_SESS_FULLNAME'] ." is Waiting for 1st Stage Approval on your side."; 
    
                    saveNotice($con, $last_id,"Bu Finance Duplicate Statement List", '', "finance/payment/bu_duplicate_statement/all_bu_duplicate_sts_list.php?lo_type=$lo_type", '', $notificationmsg, $requestbyid, $sessionid, $approval_date);
    
                }
    
                // STEP 2: Copy only normal transactions to the banking imports table.
                $copyrcds = mysqli_query($con,"INSERT INTO `fin_banking_imports`(`preview_id`,`transac_dt`,`pr_num`,`account_num`,`transac_type`,`transac_amt`,`payee_name`,`dscrptn`,`reference`,`created_on`)
                    SELECT`preview_id`,`transac_dt`,`pr_num`,`account_num`,`transac_type`,`transac_amt`,`payee_name`,`dscrptn`,`reference`,NOW()
                    FROM `fin_statement_details` WHERE `preview_id` = '" . (int)$prvw_id . "' AND `duplicate_type` = 0");
                if (!$copyrcds) {
                    throw new Exception(
                        "Normal banking import insert failed: " . mysqli_error($con)
                    );
                }
    
                //rani ============27-10-2024======================= end
                
                $prqr = mysqli_query($con, "SELECT * FROM `fin_banking_imports` WHERE `preview_id`='".$prvw_id."'");
                while ($getprn = mysqli_fetch_object($prqr)){
                    $aprvd_trnsc_amt = $getprn->transac_amt;
                    $prno = $getprn->pr_num;
                    
                    if (preg_match('/^B\d+-O\d+/', $prno)) {
                        // If it starts with B[numbers]-O[numbers] (e.g., B3-O3-348)
                        $prtyp = "B-O"; // Set a fixed type 'B' or 'B-O' Only for bonus
                    }else if (strpos($prno, '/') !== false) {
                        $prexpld = explode("/", $prno);
                        $prtyp = $prexpld[0];  // Take the first part as the type
                    }else if (strpos($prno, '-') !== false){
                        $prexpld = explode("-", $prno);
                        $prtyp = $prexpld[0];  // Take the first part as the type
                    }else{
                        $prtyp = preg_replace('/[^a-z-\/ ]/i', '', $prno);
                    }
                    if ($prno != '' && $aprvd_trnsc_amt != ''){
                        $dtlsqr = mysqli_query($con, "SELECT x.*,y.*, x.id as imprtid FROM `fin_banking_imports` x, `fin_statement_preview` y WHERE x.`preview_id`=y.`id` AND x.`pr_num`='$prno' AND y.`status`='1'");
                            $fthdtls = mysqli_fetch_object($dtlsqr);
                            // Payment Assignment Stat Update
                        $updstat = mysqli_query($con, "UPDATE `fin_banking_imports` SET `is_pay_asgnd`='1' WHERE `id`='$fthdtls->imprtid'");
                        
                        if (!$updstat) throw new Exception("Update Failed");
                        $bnkimprt_id = $fthdtls->imprtid;
                        $statement_id = $prvw_id;
                        $bankacc_id = $fthdtls->bnkacc_id;
                        $trnsc_type = $fthdtls->transac_type;
                        $orgnsn_name = $fthdtls->orgnstn_id;
                        $payee_nm = $fthdtls->payee_name;
                        if ($prtyp == "S" || $prtyp == "ST") {
                            $trnscto = "Supplier";
                        }else if ($prtyp == "V") {
                            $trnscto = "Vendor";
                        }else if ($prtyp == "T") {
                            $trnscto = "Transporter";
                        }else if ($prtyp == "G") {
                            $trnscto = "GST";
                        }else if ($prtyp == "W") {
                            $trnscto = "Withdraw";
                        }else if ($prtyp == "C") {
                            $trnscto = "Collection";
                        }else if ($prtyp == "E") {
                            $trnscto = "Expense";
                        }else if ($prtyp == "R") {
                            $trnscto = "Rent";
                        }else if ($prtyp == "O") {
                            $trnscto = "Others";
                        }else if ($prtyp == "SAREQ") {
                            $trnscto = "Salary Advance";
                        }else if ($prtyp == "LAREQ") {
                            $trnscto = "Loan Advance";
                        }else if ($prtyp == "AFREQ") {
                            $trnscto = "Asset Finance";
                        }else if ($prtyp == "CHQREQ") {
                            $trnscto = "Cheque Processing";
                        }else if ($prtyp == "SASHP") {
                            $trnscto = "Salary Processing";
                        }else if ($prtyp == "OP") {
                            $trnscto = "Operator";
                        }else if ($prtyp == "DISCREQ") {
                            $trnscto = "Bill_Discounting";
                        }else if ($prtyp == "B-O") {
                            $trnscto = "Bonus";
                        }else if ($prtyp == "Pcash") {
                            $trnscto = "Patty_Cash";
                        }else if ($prtyp == "FD") { //29-9-26
                            $trnscto = "FD";
                        } //29-9-26
                        $peinqr = mysqli_query($con, "INSERT INTO `fin_payment_entry` (`bnkimprt_id`, `statement_id`, `bankacc_id`, `preqnum`, `trnsc_type`, `orgnsn_name`, `trnscto`, `payee_nm`, `pay_assgn_stat`, `pay_approval_stat`, `status`) VALUES ('$bnkimprt_id', '$statement_id', '$bankacc_id', '$prno', '$trnsc_type', '$orgnsn_name', '$trnscto', '$payee_nm', '1', '0', '1')");
                        if (!$peinqr) throw new Exception("Insert Failed");
                        $pentry_last_id = mysqli_insert_id($con);
                        // Payment Entry Sub Tables Insertion
                        if ($pentry_last_id>0) {
                            if($prtyp == "S") {
                                // Supplier & Supplier PR Details
                                $splrdtls = mysqli_query($con, "SELECT x.*, y.* FROM `fin_payment_request_supplier` x, `fin_payment_request_supplier_pr` y WHERE x.`id`=y.`splr_req_id` AND x.`payreq_id`=y.`payreq_id` AND y.`sreqnum`='$prno'");
                                $sdtls = mysqli_fetch_object($splrdtls);
                                $pay_rqst_id = $sdtls->payreq_id;
                                $suplrnm = $sdtls->splrnm;
                                $prj_name = $sdtls->prjctnm;
                                $ponum = $sdtls->po_num;
                                $podate = $sdtls->podt;
                                $poamnt = $sdtls->poamt;
                                $pr_numbr = $sdtls->prnum;
                                $subprj_nm = $sdtls->subprj;
                                $bms_name = $sdtls->bmsnm;
                                $pramnt = $sdtls->pramt;
                                $pr_request_amt = $sdtls->reqamt;
                                $pr_paid_amnt = $aprvd_trnsc_amt; // Approval Amount Against PR
                                $pesplr = mysqli_query($con, "INSERT INTO `fin_payment_entry_supplier` (`payent_id`, `pay_rqst_id`, `suplrnm`, `prj_name`, `ponum`, `podate`, `poamnt`, `pr_numbr`, `subprj_nm`, `bms_name`, `pramnt`, `pr_request_amt`, `pr_paid_amnt`, `trnsrsn`, `trns_rqst_amt`, `trns_paid_amnt`, `status`) VALUES ('$pentry_last_id', '$pay_rqst_id', '$suplrnm', '$prj_name', '$ponum', '$podate', '$poamnt', '$pr_numbr', '$subprj_nm', '$bms_name', '$pramnt', '$pr_request_amt', '$pr_paid_amnt', '', '', '', '1')");
                                if (!$pesplr) throw new Exception("Insert Failed");
                            }else if ($prtyp == "ST") {
                                // Supplier & Supplier Transport Details
                                $splrdqr = mysqli_query($con, "SELECT x.*, y.* FROM `fin_payment_request_supplier` x, `fin_payment_request_supplier_transport` y WHERE x.`id`=y.`splr_req_id` AND x.`payreq_id`=y.`payreq_id` AND y.`streqnum`='$prno'");
                                $stdtls = mysqli_fetch_object($splrdqr);
                                $pay_rqst_id = $stdtls->payreq_id;
                                $suplrnm = $stdtls->splrnm;
                                $prj_name = $stdtls->prjctnm;
                                $ponum = $stdtls->po_num;
                                $podate = $stdtls->podt;
                                $poamnt = $stdtls->poamt;
                                $trnsrsn = $stdtls->trns_rsn;
                                $trns_rqst_amt = $stdtls->trans_req;
                                $trns_paid_amnt = $aprvd_trnsc_amt; // Approval Amount Against Transportation
                                $petsplrtr = mysqli_query($con, "INSERT INTO `fin_payment_entry_supplier` (`payent_id`, `pay_rqst_id`, `suplrnm`, `prj_name`, `ponum`, `podate`, `poamnt`, `pr_numbr`, `subprj_nm`, `bms_name`, `pramnt`, `pr_request_amt`, `pr_paid_amnt`, `trnsrsn`, `trns_rqst_amt`, `trns_paid_amnt`, `status`) VALUES ('$pentry_last_id', '$pay_rqst_id', '$suplrnm', '$prj_name', '$ponum', '$podate', '$poamnt', '', '', '', '', '', '', '$trnsrsn', '$trns_rqst_amt', '$trns_paid_amnt', '1')");
                                echo "INSERT INTO `fin_payment_entry_supplier` (`payent_id`, `pay_rqst_id`, `suplrnm`, `prj_name`, `ponum`, `podate`, `poamnt`, `pr_numbr`, `subprj_nm`, `bms_name`, `pramnt`, `pr_request_amt`, `pr_paid_amnt`, `trnsrsn`, `trns_rqst_amt`, `trns_paid_amnt`, `status`) VALUES ('$pentry_last_id', '$pay_rqst_id', '$suplrnm', '$prj_name', '$ponum', '$podate', '$poamnt', '', '', '', '', '', '', '$trnsrsn', '$trns_rqst_amt', '$trns_paid_amnt', '1')";
                                exit;
                                if (!$petsplrtr) throw new Exception("Insert Failed");
                            }else if ($prtyp == "V") {
                                // Vendor
                                $vdrdqr = mysqli_query($con, "SELECT x.*, y.* FROM `fin_payment_request_vendor` x, `fin_payment_request_vendor_subprj` y WHERE x.`id`=y.`vndr_req_id` AND x.`payreq_id`=y.`payreqid` AND y.`vreqnum`='$prno'");
                                $vrdtls = mysqli_fetch_object($vdrdqr);

                                $pay_rqst_id = $vrdtls->payreq_id;
                                $vndrnm = $vrdtls->vendornm;
                                $prjct_name = $vrdtls->prjnm;
                                $jobodr_num = $vrdtls->jobodrnum;
                                $jobodr_val = $vrdtls->jobodrval;
                                $subprjct_nm = $vrdtls->subprjid;
                                $bmsnm = $vrdtls->bmsid;
                                $wrk_dscrptn = $vrdtls->work_desc;
                                $subprjct_val = $vrdtls->subprj_val;
                                $rqst_amt = $vrdtls->req_amt;
                                //$paid_amnt = $vrdtls->payable_amt;// Approval Amount Against Vendor Payment Request
                                $paid_amnt = $aprvd_trnsc_amt;

                                $pevndr = mysqli_query($con, "INSERT INTO `fin_payment_entry_vendor` (`payent_id`, `pay_rqst_id`, `vndrnm`, `prjct_name`, `jobodr_num`, `jobodr_val`, `subprjct_nm`, `bmsnm`, `wrk_dscrptn`, `subprjct_val`, `rqst_amt`, `paid_amnt`, `status`) VALUES ('$pentry_last_id', '$pay_rqst_id', '$vndrnm', '$prjct_name', '$jobodr_num', '$jobodr_val', '$subprjct_nm', '$bmsnm', '$wrk_dscrptn', '$subprjct_val', '$rqst_amt', '$paid_amnt', '1')");
                                if (!$pevndr) throw new Exception("Insert Failed");
                            }else if ($prtyp == "T") {
                                // Transporter
                                $trinsqr = mysqli_query($con, "SELECT * FROM `fin_payment_request_transporter` WHERE `treqnum`='$prno'");
                                $trdtls = mysqli_fetch_object($trinsqr);
                                $pay_rqst_id = $trdtls->payreq_id;
                                $trnsprtrnm = $trdtls->trnsprtnm;
                                $prjctnm = $trdtls->prjid;
                                $subprjnm = $trdtls->subprj_id;
                                $bmsnm = $trdtls->bms_id;
                                $ponum = $trdtls->po_no;
                                $place_from = $trdtls->plc_from;
                                $place_to = $trdtls->place_to;
                                $distance = $trdtls->distance;
                                $material_nm = $trdtls->material;
                                $mtrl_weight = $trdtls->mat_weight;
                                $service_typ = $trdtls->srvc_typ;
                                $lry_model = $trdtls->lorry_model;
                                $dala_typ = $trdtls->dala_type;
                                $carrycap = $trdtls->carry_cap;
                                $totalamnt = $trdtls->amount;
                                $rateper_km = $trdtls->rate_per_km;
                                $rateper_kg = $trdtls->rate_per_kg;
                                $adv_prcnt = $trdtls->adv_cent;
                                $adv_amt = $trdtls->adv_amnt;
                                $final_amnt = $trdtls->final_amnt;
                                $trns_req_amt = $trdtls->rqst_amnt;
                                $paidamnt = $aprvd_trnsc_amt; // Approval Amount Against Transporter Payment Request
                                $petrns = mysqli_query($con, "INSERT INTO `fin_payment_entry_transporter` (`payent_id`, `pay_rqst_id`, `trnsprtrnm`, `prjctnm`, `subprjnm`, `bmsnm`, `ponum`, `place_from`, `place_to`, `distance`, `material_nm`, `mtrl_weight`, `service_typ`, `lry_model`, `dala_typ`, `carrycap`, `totalamnt`, `rateper_km`, `rateper_kg`, `adv_prcnt`, `adv_amt`, `final_amnt`, `trns_req_amt`, `paidamnt`, `status`) VALUES ('$pentry_last_id', '$pay_rqst_id', '$trnsprtrnm', '$prjctnm', '$subprjnm', '$bmsnm', '$ponum', '$place_from', '$place_to', '$distance', '$material_nm', '$mtrl_weight', '$service_typ', '$lry_model', '$dala_typ', '$carrycap', '$totalamnt', '$rateper_km', '$rateper_kg', '$adv_prcnt', '$adv_amt', '$final_amnt', '$trns_req_amt', '$paidamnt', '1')");
                                if (!$petrns) throw new Exception("Insert Failed");
                            }else if ($prtyp == "G") {
                                // GST
                                $ginqr = mysqli_query($con, "SELECT * FROM `fin_payment_request_gst` WHERE `greqnum`='$prno'");
                                $gdtls = mysqli_fetch_object($ginqr);

                                $pay_rqst_id = $gdtls->payreq_id;
                                $organisation = $gdtls->orgnstn;
                                $state_nm = $gdtls->statenm;
                                $gstnum = $gdtls->gstin;
                                $gst_req_amt = $gdtls->amnt;
                                $fromdate = $gdtls->fromdt;
                                $todate = $gdtls->todt;
                                $paid_gst_amt = $aprvd_trnsc_amt; // Approval Amount Against GST Payment Request

                                $pegst = mysqli_query($con, "INSERT INTO `fin_payment_entry_gst` (`payent_id`, `pay_rqst_id`, `organisation`, `state_nm`, `gstnum`, `gst_req_amt`, `fromdate`, `todate`, `paid_gst_amt`, `status`) VALUES ('$pentry_last_id', '$pay_rqst_id', '$organisation', '$state_nm', '$gstnum', '$gst_req_amt', '$fromdate', '$todate', '$paid_gst_amt', '1')");
                                if (!$pegst) throw new Exception("Insert Failed");
                            }else if ($prtyp == "W") {
                                // Withdraw
                                $wdqr = mysqli_query($con, "SELECT * FROM `fin_payment_request_withdraw` WHERE `wreqnum`='$prno'");
                                $wdtls = mysqli_fetch_object($wdqr);

                                $pay_rqst_id = $wdtls->payreq_id;
                                $wdrawer_nm = $wdtls->drwrnm;
                                $withdrw_req_amt = $wdtls->req_amnt;
                                $paid_wd_amt = $aprvd_trnsc_amt; // Approval Amount Against Withdraw Payment Request

                                $pewdr = mysqli_query($con, "INSERT INTO `fin_payment_entry_owner_withdraw` (`payent_id`, `pay_rqst_id`, `wdrawer_nm`, `withdrw_req_amt`, `paid_wd_amt`, `status`) VALUES ('$pentry_last_id', '$pay_rqst_id', '$wdrawer_nm', '$withdrw_req_amt', '$paid_wd_amt', '1')");
                                if (!$pewdr) throw new Exception("Insert Failed");
                            }else if ($prtyp == "C") {
                                // Collection
                                $clctnqr = mysqli_query($con, "SELECT * FROM `fin_payment_request_collection` WHERE `creqnum`='$prno'");
                                $ctndtls = mysqli_fetch_object($clctnqr);

                                $pay_rqst_id = $ctndtls->payreq_id;
                                $debtor_typ = $ctndtls->dbtr_typ;
                                $clientnm = $ctndtls->client_nm;
                                $col_req_amt = $ctndtls->rqst_amnt;
                                $paid_col_amt = $aprvd_trnsc_amt;

                                $pecol = mysqli_query($con, "INSERT INTO `fin_payment_entry_collection` (`payent_id`, `pay_rqst_id`, `debtor_typ`, `clientnm`, `col_req_amt`, `paid_col_amt`, `status`) VALUES ('$pentry_last_id', '$pay_rqst_id', '$debtor_typ', '$clientnm', '$col_req_amt', '$paid_col_amt', '1')");
                                if (!$pecol) throw new Exception("Insert Failed");
                            }else if ($prtyp == "E") {
                                // Expense
                                $expnsqr = mysqli_query($con, "SELECT * FROM `exp_payment_request` WHERE `req_no`='$prno'");
                                $expdtls = mysqli_fetch_object($expnsqr);

                                $pay_rqst_id = $expdtls->id;
                                $req_no = $expdtls->req_no;
                                $expns_for = $expdtls->req_for;
                                $exp_for_empcode = $expdtls->req_for_emp_code;
                                $prjct = $expdtls->project_id;
                                $sub_prjct = $expdtls->sub_project_id;
                                $bmsnm = $expdtls->bill_milestone;
                                $exp_req_amt = $expdtls->total_amount;
                                $paid_exp_amt = $aprvd_trnsc_amt;

                                $pexpense = mysqli_query($con, "INSERT INTO `fin_payment_entry_expense` (`payent_id`, `pay_rqst_id`, `expns_for`, `exp_for_empcode`, `prjct`, `sub_prjct`, `bmsnm`, `expreqno`, `exp_req_amt`, `paid_exp_amt`, `status`) VALUES ('$pentry_last_id', '$pay_rqst_id', '$expns_for', '$exp_for_empcode', '$prjct', '$sub_prjct', '$bmsnm', '$req_no', '$exp_req_amt', '$paid_exp_amt', '1')");
                                if (!$pexpense) throw new Exception("Insert Failed");
                            }else if ($prtyp == "R") {
                                // Rent
                                $rentqr = mysqli_query($con, "SELECT x.*, y.* FROM `fin_payment_request_rent`x, `fin_payment_request_rent_details` y WHERE x.`id`=y.`last_rnt_req_id` AND x.`payreq_id`=y.`payreq_id` AND y.`rnt_rqst_num`='$prno'");
                                $rntdtls = mysqli_fetch_object($rentqr);

                                $pay_rqst_id = $rntdtls->payreq_id;
                                $orgnstn = $rntdtls->org_id;
                                $rent_yr = $rntdtls->year;
                                $rnt_month = $rntdtls->month;
                                $rent_typ = $rntdtls->type;
                                $purpose = $rntdtls->purpose;
                                $rnt_code = $rntdtls->rnt_code;
                                $rnt_dt = $rntdtls->rnt_dt;
                                $client = $rntdtls->client;
                                $prjct = $rntdtls->p_id;
                                $sub_prj = $rntdtls->sp_id;
                                $rent_req_amt = $rntdtls->rate;
                                $paid_rent_amt = $aprvd_trnsc_amt;

                                $pernt = mysqli_query($con, "INSERT INTO `fin_payment_entry_rent` (`payent_id`, `pay_rqst_id`, `orgnstn`, `rent_yr`, `rnt_month`, `rent_typ`, `purpose`, `rnt_code`, `rnt_dt`, `client`, `prjct`, `sub_prj`, `rent_req_amt`, `paid_rent_amt`, `status`) VALUES ('$pentry_last_id', '$pay_rqst_id', '$orgnstn', '$rent_yr', '$rnt_month', '$rent_typ', '$purpose', '$rnt_code', '$rnt_dt', '$client', '$prjct', '$sub_prj', '$rent_req_amt', '$paid_rent_amt', '1')");
                                if (!$pernt) throw new Exception("Insert Failed");
                            }else if ($prtyp == "SAREQ") {
                                // Salary Advance
                                $sadqr = mysqli_query($con, "SELECT x.id AS emid,x.early_sal_req_id,x.emp_srvc_reg_id,x.esadv_id AS esa_id,x.esalapproved_amount,x.amount_paid, y.* FROM `hr_earlysalary_emi_details`x, `hr_earlysalary_request` y WHERE x.`id`=y.`early_sal_req_id` AND x.`early_sal_req_id`='$prno'");
                                $sadtls = mysqli_fetch_object($sadqr);

                                $emp_srvc_reg_id = $sadtls->emp_srvc_reg_id;
                                $early_sal_req_id = $sadtls->early_sal_req_id;
                                $fullname_id = $sadtls->fullname_id;
                                $org_id = $sadtls->org_id;
                                $purpose = $sadtls->purpose;
                                $message = $sadtls->message;
                                $esadv_id = $sadtls->esa_id;
                                $esalapproved_amount = $aprvd_trnsc_amt;
                                $amount_paid = $sadtls->amount_paid;

                                $pesal = mysqli_query($con, "INSERT INTO `fin_payment_entry_sal_adv` (`payent_id`, `early_sal_req_id`, `fullname_id`, `purpose`, `message`, `esadv_id`, `esalapproved_amount`, `amount_paid`, `status`) VALUES ('$pentry_last_id', '$early_sal_req_id', '$fullname_id', '$purpose', '$message', '$esadv_id', '$esalapproved_amount', '$amount_paid', '1')");
                                if (!$pesal) throw new Exception("Insert Failed");
                            }else if ($prtyp == "LAREQ") {
                                // Loan Advance
                                $loanadqr = mysqli_query($con, "SELECT * FROM `hr_advanceloan_request` WHERE `req_id`='$prno'");
                                $ladtls = mysqli_fetch_object($loanadqr);

                                $req_id = $ladtls->req_id;
                                $fullname_id = $ladtls->fullname_id;
                                $purpose = $ladtls->purpose;
                                $message = $ladtls->message;
                                $loan_id = $ladtls->loan_id;

                                $l_amount = $aprvd_trnsc_amt;

                                $peloan = mysqli_query($con, "INSERT INTO `fin_payment_entry_loan_adv` (`payent_id`, `req_id`, `fullname_id`, `purpose`, `message`, `l_amount`, `loan_id`, `status`) VALUES ('$pentry_last_id', '$req_id', '$fullname_id', '$purpose', '$message', '$l_amount', '$loan_id', '1')");
                                if (!$peloan) throw new Exception("Insert Failed");
                            }else if ($prtyp == "AFREQ") {
                                // Loan Advance
                                $loanadqr = mysqli_query($con, "SELECT * FROM `hr_assetfinance_request` WHERE `af_req_id`='$prno'");
                                $ladtls = mysqli_fetch_object($loanadqr);

                                $af_req_id = $ladtls->af_req_id;
                                $name_id = $ladtls->name_id;
                                $purpose = $ladtls->purpose;
                                $message = $ladtls->message;
                                $astfinl_id = $ladtls->astfinl_id;
                                $afl_amount = $aprvd_trnsc_amt;

                                $peasstfin = mysqli_query($con, "INSERT INTO `fin_payment_entry_asset_fin` (`payent_id`, `af_req_id`, `name_id`, `afl_amount`, `purpose`, `message`, `astfinl_id`, `status`) VALUES ('$pentry_last_id', '$af_req_id', '$name_id', '$afl_amount', '$purpose', '$message', '$astfinl_id', '1')");
                                if (!$peasstfin) throw new Exception("Insert Failed");
                            }else if ($prtyp == "SASHP") {
                                // Loan Advance
                                $loanadqr = mysqli_query($con, "SELECT t2.*, t1.* FROM hr_employee_salary_processing t1 INNER JOIN hr_employee_salary_report t2 ON t1.`id` = t2.`unique_id` WHERE t2.req_id = '$prno' AND t1.`f_appr`='3' AND t1.`status`='1'");
                                $ladtls = mysqli_fetch_object($loanadqr);

                                $benif_acc = $ladtls->emp_id;
                                $orgname = $ladtls->org_nm;
                                $location = $ladtls->location_id;
                                $month = $ladtls->month;
                                $message = $ladtls->message;
                                $paid_amnt = $ladtls->aprvd_trnsc_amt;

                                $empsqaf = mysqli_query($con, "INSERT INTO `fin_payment_entry_sal_pro` (`payent_id`, `sp_req_id`, `benif_acc`, `orgname`, `location`, `month`, `sp_amount`,`sp_remarks`, `status`) VALUES ('$pentry_last_id', '$prno', '$benif_acc', '$orgname', '$location', '$month','$paid_amnt', '', '1')");
                                if (!$empsqaf) throw new Exception("Insert Failed");
                            }else if ($prtyp == "O") {
                                // Others
                                $othrqr = mysqli_query($con, "SELECT * FROM `fin_payment_request_others` WHERE `oreqnum`='$prno'");
                                $othrdtls = mysqli_fetch_object($othrqr);
                                $pay_rqst_id = $othrdtls->payreq_id;
                                $othrhd = $othrdtls->othrhead;
                                $particlr = $othrdtls->prtclr;
                                $othr_req_amt = $othrdtls->reqst_amt;
                                $paid_othr_amt = $aprvd_trnsc_amt;
                                $peoth = mysqli_query($con, "INSERT INTO `fin_payment_entry_others` (`payent_id`, `pay_rqst_id`, `othrhd`, `particlr`, `othr_req_amt`, `paid_othr_amt`, `status`) VALUES ('$pentry_last_id', '$pay_rqst_id', '$othrhd', '$particlr', '$othr_req_amt', '$paid_othr_amt', '1')");
                                if (!$peoth) throw new Exception("Insert Failed");
                            }else if ($prtyp == "OP"){
                                $operator = mysqli_query($con, "SELECT * FROM `prj_optr_payrqst` WHERE `rqstno` LIKE  '".$prno."'");
                                $operatodtls = mysqli_fetch_object($operator);
                                $pay_rqst_id = $operatodtls->pay_request_id;// payrequest id
                                $operatorid  = $operatodtls->operatorid;//operator id 
                                $rqstno  = $operatodtls->rqstno;//request number 
                                $optraccno = $operatodtls->optr_acntno;//account number
                                $requestmonth = $operatodtls->noofmonth;// no of months 
                                $operator_amt = $operatodtls->optramount ? $operatodtls->optramount : '0.00';// operator rate amount
                                $request_amt = $operatodtls->rqst_amount ? $operatodtls->rqst_amount : '0.00'; // request amount
                                $paid_amt = $aprvd_trnsc_amt; // paid amount means excel amount
                                $rqst_date = $operatodtls->rqst_date;// request date 
                                $apvldate = $todaydate;
                                $peoprt = mysqli_query($con, "INSERT INTO `fin_payment_entry_operator` (`fin_pay_entry_id`, `pay_request_id`, `pay_req_num`, `operatorid`, `optraccno`, `rqsted_month`, `optr_rate`,`request_amt`,`amountpaid`,`entrydate`,`aprovalstate`,`aprvldate`) VALUES ('$pentry_last_id', '$pay_rqst_id','$rqstno','$operatorid' ,'$optraccno','$requestmonth', '$operator_amt','$request_amt','$paid_amt', '$rqst_date', '0','$apvldate')");
                                if (!$peoprt) throw new Exception("Insert Failed");
                            }else if ($prtyp == "CHQREQ"){
                                $chequedetails = mysqli_query($con, "SELECT * FROM `chq_rqentry` WHERE `chquniqnm`='$prno'");
                                $chequeresult = mysqli_fetch_object($chequedetails);
                                $pay_rqst_id  = $chequeresult->id;
                                $req_no	= $chequeresult->chquniqnm;
                                $req_by	= $chequeresult->enteredby;
                                $purpose = $chequeresult->descrip;
                                $chqclient	= $chequeresult->prtynm;
                                $chqmessage	= '';
                                $chq_rqst_amt = $chequeresult->amount;
                                $paid_amnt = $aprvd_trnsc_amt; // paid amount means excel amount
                                $status	= $chequeresult->aprvl_status;
                                $created_at	= $chequeresult->created_on;
                                $empcode = '';
                                $chqno = '';
                                $pecheque = mysqli_query($con, "INSERT INTO `fin_payment_entry_chq` (`payent_id`, `pay_rqst_id`, `req_no`, `req_by`,`empcode`,`chqno`,`purpose`,`chqclient`,`chqmessage`,`chq_rqst_amt`,`paid_amnt`,`status`,`created_at`) VALUES ('$pentry_last_id', '$pay_rqst_id','$req_no','$req_by' ,'$empcode','$chqno','$purpose','$chqclient','$chqmessage', '$chq_rqst_amt','$paid_amnt', '$status', '$created_at')");
                                if (!$pecheque) throw new Exception("Insert Failed");
                            }
                            else if ($prtyp == "DISCREQ"){
                                $bill_query = mysqli_query($con,"SELECT bnk.request_no AS pay_request_id,bnk.*, frd.* FROM fin_rxil_discounting frd LEFT JOIN fin_payment_entry fpe ON frd.discount_req_no = fpe.preqnum LEFT JOIN fin_rxil_bankerupdate bnk ON frd.id = bnk.request_no WHERE bnk.status = '1' AND frd.status = '1' AND frd.discount_req_no = '$prno'");
                                $bill_result = mysqli_fetch_object($bill_query);
                                $pay_request_id = $bill_result->pay_request_id;
                                $reqno = $bill_result->discount_req_no;
                                $organisation = $bill_result->organ_id;
                                $financerqry = mysqli_query($con,"SELECT id,companynm FROM prj_creditor WHERE id = '$bill_result->finacer_id'");
                                $fthfinancer = mysqli_fetch_object($financerqry);
                                $trader = $fthfinancer->id;
                                $projectqry = mysqli_query($con,"SELECT id,pname FROM prj_project WHERE id = '$bill_result->prj_id'");
                                $fthproject = mysqli_fetch_object($projectqry);
                                $prj_id = $fthproject->id;
                                $subprjqry = mysqli_query($con,"SELECT id,spname FROM prj_subproject WHERE id = '$bill_result->subprj_id'");
                                $fthsubprj = mysqli_fetch_object($subprjqry);
                                $subprj_id = $fthsubprj->id;
                                $created_by = mysqli_real_escape_string($con, $_SESSION['ERP_SESS_ID']);
                                $created_on = date('Y-m-d H:i:s');
                                $qry = mysqli_query($con, "SELECT SUM(total_amount) AS total_amt FROM fin_rxil_discounting_details WHERE discounting_id=$bill_result->id");
                                $ftch = mysqli_fetch_object($qry);
                                $totalamount = $ftch->total_amt;
                                $details_query = mysqli_query($con, "INSERT INTO fin_payment_entry_rxil (payent_id, pay_rqst_id, req_no, organ_id, financer_id, prj_id, subprj_id, other_charge, total_amount,amount,other_reason, `message`, created_by, created_on, `status`) VALUES ('$pentry_last_id', '$pay_request_id', '$reqno', '$organisation', '$trader','$prj_id', '$subprj_id','', '$totalamount', '$totalamount', '', '','$created_by', '$created_on', '1')");
                                if (!$details_query) throw new Exception("Insert Failed");
                                $last_id = mysqli_insert_id($con);
                                $qry_details = mysqli_query($con, "SELECT * FROM fin_rxil_discounting_details WHERE discounting_id=$bill_result->id");
                                if(mysqli_num_rows($qry_details)){
                                   while($ftch_qry_details = mysqli_fetch_object($qry_details)){
                                        $inv_no = $ftch_qry_details->invoice_no;
                                        $inv_type = $ftch_qry_details->invoice_type;
                                        $inv_name =  $ftch_qry_details->invoice_name;
                                        $amount = $ftch_qry_details->amount;
                                        $invdetails = mysqli_query($con, "INSERT INTO fin_payment_entry_rxil_dtls (payEntRxil_id, payent_id, pay_rqst_id, inv_type, inv_name, inv_no, amount, created_on) VALUES ('$last_id', '$pentry_last_id', '$pay_request_id', '$inv_type', '$inv_name', '$inv_no', '$amount', '$created_on')");
                                        if (!$invdetails) throw new Exception("Insert Failed");
                                    }
                                }
                                
                                
                            }
                            else if ($prtyp == "B-O") {
                                // BONUS
                                $bns_sql = mysqli_query($con,"SELECT t2.`emp_id`, t2.`bns_amt`, t1.`org_id`, t1.`salary_date`,t1.`b_msg` FROM `hr_bonus_request` t1 INNER JOIN `hr_bonus_emp_list` t2 ON t1.`id` = t2.`ebr_id` WHERE t2.`emp_sl_id`='$prno' AND t1.`b_status`='1' ");
                                $fetch = mysqli_fetch_object($bns_sql);
                                $org_id   = $fetch->org_id; 
                                $emp_id   = $fetch->emp_id;
                                $bns_amt  = $fetch->bns_amt;
                                $salary_date = $fetch->salary_date;
                                $b_msg       = $fetch->b_msg;
                                //--for designation, department, location  
                                $qry =  mysqli_query($con, "SELECT y.id as empID, x.department_id, x.location_id, p.`id` AS prjId , p.`pname`, s.id AS subprjId, s.`spname` FROM hr_employee_service_register x 
                                    LEFT JOIN mstr_emp y ON x.emp_name = y.id 
                                    LEFT JOIN hr_department a ON x.department_id = a.id 
                                    LEFT JOIN hr_location b ON x.location_id = b.id
                                    LEFT JOIN prj_project p ON x.prj_id = p.id 
                                    LEFT JOIN prj_subproject s ON x.subprj_id = s.id  
                                    WHERE x.ref_id = 0 AND y.status='1' AND x.org_nm='$org_id' AND y.id='$emp_id' 
                                    UNION
                                    SELECT y.id as empID, x.department_id, x.location_id, p.`id` AS prjId , p.`pname`, s.id AS subprjId, s.`spname` FROM hr_employee_service_register x 
                                    LEFT JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id 
                                    LEFT JOIN hr_department a ON x.department_id = a.id 
                                    LEFT JOIN hr_location b ON x.location_id = b.id
                                    LEFT JOIN prj_project p ON x.prj_id = p.id 
                                    LEFT JOIN prj_subproject s ON x.subprj_id = s.id  
                                    WHERE x.ref_id <> 0 AND y.status='1' AND x.org_nm='$org_id' AND y.id='$emp_id'" );
                                $empVls = mysqli_fetch_object($qry);
                                $department_id  = $empVls->department_id;
                                $location_id    = $empVls->location_id;
                                $prjId          = ($empVls->prjId != '0') ? $empVls->prjId : '';
                                $prjNm          = ($empVls->prjId != '0') ? $empVls->pname : '';
                                $subprjId       = ($empVls->subprjId != '0') ? $empVls->subprjId : '';
                                $subprjNm       = ($empVls->subprjId != '0') ? $empVls->spname   : '';
                                
                                $insrt_Bnsqry = mysqli_query($con, "INSERT INTO `fin_payment_entry_bonus`(`payent_id`, `bonus_req_id`, `benif_acc`, `orgname`, `prjId`, `subprjId`, `location_id`, `month`, `req_amount`, `totl_bonus_paid_amount`, `request_by`, `request_date`, `status`) VALUES ('$pentry_last_id','$prno','$emp_id','$org_id','$prjId','$subprjId','$location_id','$salary_date','$bns_amt','$bns_amt','$stat_msg_by','$created_on','1')");
                                if (!$insrt_Bnsqry) throw new Exception("Insert Failed");
                            }
                            else if ($prtyp == "Pcash") {

                            	// 1. Capture Form Data
                            	$pc_req_id = mysqli_real_escape_string($con, $_POST['patty_req_primary_id']);
                            	$other_charges_id = mysqli_real_escape_string($con, $_POST['other_charges_reason']);
                            	$other_charge_amt = mysqli_real_escape_string($con, $_POST['other_charges_amount']);
                            	
                            	// 2. Fetch Original Request Data for the record
                            	$orig_res = mysqli_query($con, "SELECT unique_id,org_id, prj_id, subprj_id, payment_type, head, payment_creditor, req_amount FROM fin_patty_cash_request WHERE unique_id  = '$prno'");
                            	$orig = mysqli_fetch_assoc($orig_res);
                            
                            	$base_amt = $orig['req_amount'];
                                
                            	// 4. Insert into Patty Cash Detail Table
                            	$sql_pc = "INSERT INTO `fin_payment_entry_patty_cash` 
                            		(`parent_id`,`patty_pr_num`, `pc_req_id`, `org_id`, `prj_id`, `subprj_id`, `payment_type`, `head_id`, `payment_creditor`, 
                            		`request_amount`, `other_charges_id`, `other_charge_amt`, `total_requested_amount`, `created_by`, `created_on`) 
                            		VALUES 
                            		('$pentry_last_id', '".$orig['unique_id']."','$pc_req_id', '".$orig['org_id']."', '".$orig['prj_id']."', '".$orig['subprj_id']."', '".$orig['payment_type']."', '".$orig['head']."', '".$orig['payment_creditor']."', 
                            		'$base_amt', '0', '0', '$base_amt', '$stat_msg_by', '$created_on')";
                            
                            	if (!mysqli_query($con, $sql_pc)) throw new Exception("Patty Cash insertion failed: " . mysqli_error($con));
                            }
                            else if ($prtyp == "FD") { //29-9-26
                              
                            	$orig_res = mysqli_query($con, "SELECT * FROM fin_fddtls  WHERE unique_fd_id   = '$prno'");
                            	$orig = mysqli_fetch_assoc($orig_res);
                            
                            	$base_amt = $orig['fd_amt'];

                            	// 4. Insert into Patty Cash Detail Table
                            	$sql_pc = "INSERT INTO fin_payment_entry_fd(payent_id, pay_rqst_id, req_no, req_by, empcode, prj_name, sprj_name, fdno, fdpurpose, fd_message, fd_rqst_amt, other_charges_id, other_charge_amt, paid_amnt, status, fd_attch, fd_transactions_id, bank_acc, bank_name, bank_ifsc) VALUES ('$pentry_last_id','0','','0','','".$orig['prj_id']."','".$orig['sprj_id']."','".$orig['id']."','','','$base_amt','','','','1','','','".$orig['accntno']."','".$orig['fd_banknm']."','".$orig['bank_ifsc']."')";
                            
                            	if (!mysqli_query($con, $sql_pc)) throw new Exception("Patty Cash insertion failed: " . mysqli_error($con));
                            } //29-9-26

                        }
                    }
                }
          }

          //if ($updstat) {
            $requestdetails = mysqli_query($con, "SELECT * FROM `fin_statement_preview` WHERE `id` = '" . $parent_id . "'");
            $requestrecord = mysqli_fetch_object($requestdetails);
            $final_req_amt = $requestrecord->payreq_amt;
            $requestid = $requestrecord->upload_by;
            $paystatus = $requestrecord->is_approved;
            // echo "$paystatus";
            // exit;
            if ($paystatus == '1') {
                $updpayreq = mysqli_query($con, "UPDATE `fin_statement_preview` SET `updated_at` = '" . $created_on . "' WHERE `id`='" . $parent_id . "'");
                if (!$updpayreq) throw new Exception("Main table update failed.");
                $notificationmsg = "Banking statement Approved By " . $_SESSION['ERP_SESS_FULLNAME'];
                sendWfnotification($con, $notificationmsg, $parent_id, "Banking Statement Imports", '', '', $requestid, "finance/bankassign/mngimprtstmnt.php", '');
            } elseif ($paystatus == '2') {
                $url = 'finance/bankassign/mngbankacc.php';
                $menuid = getMenuById($con, $url);
                $deptid = getdeptid($con, $requestid);
                $employeeid = getapprover($con, $menuid, $apprvstageno, $paystatus, '', '', $deptid, '', $requestid);
                $notificationmsg = "Banking statement Approved By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for Next stage approval";
                sendWfnotification($con, $notificationmsg, $payreqid, "Banking Statement Imports", '', '', $employeeid, "finance/bankassign/mngimprtstmnt.php", '');
            }
            mysqli_commit($con);
            echo 1;
        }catch (Exception $e) {
            mysqli_rollback($con);
            error_log("approval_details error: " . $e->getMessage());
            echo "Error: " . $e->getMessage(); // temp for debugging
        }
}

//For reject action
if ($_POST['action'] == 'reject') {
    $parent_id = $_POST['rowid']; //id fin_statement_preview
    $reqaprvlmsg = mysqli_real_escape_string($con,$_POST['reqaprvlmsg']);
    $stat_msg_by = $_SESSION['ERP_SESS_ID'];
    $created_on = date('Y-m-d H:i:s');
    $ipaddress = $_SERVER['REMOTE_ADDR'];
    $menuid = $_POST['menuid'];
    $stageno = $_POST['stageno']; // current stage
    $status = $_POST['status']; // current status
    $request_amount = '';
    $req_status = 6;
    $fnlstat = mysqli_query($con, "UPDATE `fin_statement_preview` SET `is_approved`='6' WHERE `id`='$parent_id'");
    if ($fnlstat) {
        $detailssql = mysqli_query($con, "INSERT INTO bnkimp_req_aprvl_msg( `request_id`, `reqaprvlmsg`, `hold_days`, `created_on`, `stat_msg_by`, `stage_remark`, `reqaprvstg`,`hold_end_date`,`req_status`,`ipaddress`) VALUES('$parent_id','$reqaprvlmsg','0','$created_on','$stat_msg_by','Reject','$stageno','0000-00-00','$is_approved','$ipaddress')");
        $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='" . $stat_msg_by . "'");
        $empdtls = mysqli_fetch_object($empdetails);
        $empname = $empdtls->fullname; //Action Done by this person
        $requestbydtls = mysqli_query($con, "SELECT * FROM `fin_statement_preview` WHERE `id`='" . $parent_id . "'");
        $requestby = mysqli_fetch_object($requestbydtls);
        $requestbyid = $requestby->upload_by; //created by this person
        /*notification */
            $notificationmsg = "Banking statement is Rejected by " . $empname;
            sendWfnotification($con, $notificationmsg, $parent_id, "Banking Statement Imports", '', '', $requestbyid, "finance/bankassign/mngimprtstmnt.php", '');
        /*notification */
    }
    echo 1;
}

//For Hold action
if ($_POST['action'] == 'hold') {
    $parent_id = $_POST['rowid']; //id fin_statement_preview
    $reqaprvlmsg = mysqli_real_escape_string($con,$_POST['reqaprvlmsg']);
    $hold_days = $_POST['holdDays'];
    $stat_msg_by = $_SESSION['ERP_SESS_ID'];
    $created_on = date('Y-m-d H:i:s');
    $ipaddress = $_SERVER['REMOTE_ADDR'];

    $menuid = $_POST['menuid'];
    $stageno = $_POST['stageno']; // current stage
    $status = $_POST['status']; // current status
    $request_amount = '';
    
    $req_status = 4;
    
    $fnlstat = mysqli_query($con, "UPDATE `fin_statement_preview` SET `is_approved`='4' WHERE `id`='" . $parent_id . "'");
    if ($fnlstat) {
        $hold_end_date = date('Y-m-d', strtotime("+".$hold_days." days"));
        $sql = mysqli_query($con, "INSERT INTO bnkimp_req_aprvl_msg( `request_id`, `reqaprvlmsg`, `hold_days`, `created_on`, `stat_msg_by`, `stage_remark`, `reqaprvstg`,`hold_end_date`,`req_status`,`ipaddress`) VALUES('$parent_id','$reqaprvlmsg','$hold_days','$created_on','$stat_msg_by','Hold','$stageno','$hold_end_date','$req_status','$ipaddress')");
        $histrorydetails = mysqli_query($con, "SELECT * FROM `bnkimp_req_aprvl_msg` WHERE `request_id` = '" . $parent_id . "' AND `req_status` = '4'");
        $final_req = mysqli_fetch_object($histrorydetails);
        $last_id = $final_req->request_id;
        $empdetails = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE `id`='" . $final_req->stat_msg_by . "'");
        $empdtls = mysqli_fetch_object($empdetails);
        $empname = $empdtls->fullname; //Action Done by this person
        $requestbydtls = mysqli_query($con, "SELECT * FROM `fin_statement_preview` WHERE `id`='" . $parent_id . "'");
        $requestby = mysqli_fetch_object($requestbydtls);
        $requestbyid = $requestby->upload_by; //created by this person
        /*notification */
            $notificationmsg = "Banking statement is Hold by " . $empname;
            sendWfnotification($con, $notificationmsg, $last_id, "Banking Statement Imports", '', '', $requestbyid, "finance/bankassign/mngimprtstmnt.php", '');
        /*notification */
    }
    echo 1;
}

//for release action
if ($_POST['action'] == 'release') {
    $parent_id = $_POST['rowid']; //id fin_statement_preview
    $reqaprvlmsg = mysqli_real_escape_string($con,$_POST['reqaprvlmsg']);
    $stat_msg_by = $_SESSION['ERP_SESS_ID'];
    $created_on = date('Y-m-d H:i:s');
    $ipaddress = $_SERVER['REMOTE_ADDR'];
    $menuid = $_POST['menuid'];
    $stageno = $_POST['stageno']; // current stage
    $status = $_POST['status']; // current status
    $request_amount = '';
    $main_table = "fin_statement_preview";
    $details_table = "bnkimp_req_aprvl_msg";
    $approve = "req_status";
    $refidcol = "request_id"; // parent id coulmn name in approval details table
    $approvercol ="stat_msg_by";// approved by column name in approval details table

    if($stageno == 0){
        $updstat = mysqli_query($con, "UPDATE `fin_statement_preview` SET `current_aprvl_stage` = '" . $stageno . "',`is_approved`='0' WHERE `id`='" . $parent_id . "'");
    }else{
        $updstat = mysqli_query($con, "UPDATE `fin_statement_preview` SET `is_approved`='2' WHERE `id`='" . $parent_id . "'");
    }

    if ($updstat) {
        $requestdetails = mysqli_query($con, "SELECT * FROM `fin_statement_preview` WHERE `id` = '" . $parent_id . "'");
        $requestrecord = mysqli_fetch_object($requestdetails);
        $requestid = $requestrecord->id;
        $paystatus = $requestrecord->is_approved;
        if ($paystatus == '1') {
            $notificationmsg = "Banking statement is Approved By " . $_SESSION['ERP_SESS_FULLNAME'];
            sendWfnotification($con, $notificationmsg, $payreqid, "Banking Statement Imports", '', '', $requestid, "finance/bankassign/mngimprtstmnt.php", '');
        } elseif ($paystatus == '2' || $paystatus == '0') {
            $notificationmsg = "Banking statement is Released By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for Next stage approval";
            sendWfnotification($con, $notificationmsg, $payreqid, "Banking Statement Imports", '', '', $requestid, "finance/bankassign/mngimprtstmnt.php", '');
        }
        $sql = mysqli_query($con, "INSERT INTO bnkimp_req_aprvl_msg( `request_id`, `reqaprvlmsg`, `hold_days`, `created_on`, `stat_msg_by`, `stage_remark`, `reqaprvstg`,`hold_end_date`,`req_status`,`ipaddress`) VALUES('$parent_id','$reqaprvlmsg','0','$created_on','$stat_msg_by','Release','$stageno','','95','$ipaddress')");
        if ($sql) {
            $expnmsg_sql=  "UPDATE $details_table SET req_status ='96'  WHERE request_id = '".$parent_id."' AND req_status= '4' ";
            $sql_query5 = mysqli_query($con, $expnmsg_sql);
            echo 1;
        }
    }
}
?>