<?php 
require_once('../auth.php');
require_once('../config.php'); 
include "dbFunctions.php";
$db = new Dbfunctions($con);
?>
<?php
  $history="-1";
?>

<?php if(isset($_GET['id']) && isset($_GET['aprvl'])){ //Add Query 
    $prvw_id = $_GET['id'];
    $aprvl = $_GET['aprvl'];
    //print_r($_REQUEST);exit();

    if ($aprvl == 1) {
        // Approve

        $updtqr = mysqli_query($con, "UPDATE `fin_statement_preview` SET `is_approved`='1' WHERE `id`='$prvw_id'");

        if ($updtqr) {
            $copyrcds = mysqli_query($con, "INSERT INTO `fin_banking_imports` (`preview_id`, `transac_dt`, `pr_num`, `account_num`, `transac_type`, `transac_amt`, `payee_name`, `dscrptn`, `reference`) SELECT preview_id, transac_dt, pr_num, account_num, transac_type, transac_amt, payee_name, dscrptn, reference FROM `fin_statement_details` WHERE `preview_id`='$prvw_id'");

            if ($copyrcds){
                $msg = "Bank Statement Has Been Approved And Records Assigned To The Mentioned Bank Account";

                // Fetching The Payment Request Numbers
                $prqr = mysqli_query($con, "SELECT * FROM `fin_banking_imports` WHERE `preview_id`='$prvw_id'");

                while ($getprn = mysqli_fetch_object($prqr)){
                    $aprvd_trnsc_amt = $getprn->transac_amt;
                    $prno = $getprn->pr_num;
                    $prexpld = explode("/", $prno);
                    $prtyp = $prexpld[0];

                    $reqamnt=-1;
                    if ($prtyp == "S" || $prtyp == "ST") {
                        $trnscto = "Supplier";
                        $reqamnt = $db->shownamefromidAlt("SUM(reqamt)","fin_payment_request_supplier_pr","sreqnum='$prno' AND payreq_id IN(SELECT pay_request_id FROM fin_all_pay_request WHERE payreq_status='1') LIMIT 1");
                    }
                    else if ($prtyp == "V") {
                        $trnscto = "Vendor";
                        $reqamnt = $db->shownamefromidAlt("SUM(req_amt)","fin_payment_request_vendor_subprj","vreqnum='$prno' AND payreqid IN(SELECT pay_request_id FROM fin_all_pay_request WHERE payreq_status='1') LIMIT 1");
                    }
                    else if ($prtyp == "T") {
                        $trnscto = "Transporter";
                        $reqamnt = $db->shownamefromidAlt("SUM(rqst_amnt)","fin_payment_request_transporter","treqnum='$prno' AND payreq_id IN(SELECT pay_request_id FROM fin_all_pay_request WHERE payreq_status='3') LIMIT 1");
                    }
                    else if ($prtyp == "G") {
                        $trnscto = "GST";
                        $reqamnt = $db->shownamefromidAlt("SUM(amnt)","fin_payment_request_gst","greqnum='$prno' AND payreq_id IN(SELECT pay_request_id FROM fin_all_pay_request WHERE payreq_status='3') LIMIT 1");
                    }
                    else if ($prtyp == "W") {
                        $trnscto = "Withdraw";
                        $reqamnt = $db->shownamefromidAlt("SUM(req_amnt)","fin_payment_request_withdraw","wreqnum='$prno' AND payreq_id IN(SELECT pay_request_id FROM fin_all_pay_request WHERE payreq_status='3') LIMIT 1");
                    }
                    else if ($prtyp == "C") {
                        $trnscto = "Collection";
                        $reqamnt = $db->shownamefromidAlt("SUM(rqst_amnt)","fin_payment_request_collection","creqnum='$prno' AND payreq_id IN(SELECT pay_request_id FROM fin_all_pay_request WHERE payreq_status='3') LIMIT 1");
                    }
                    else if ($prtyp == "E") {
                        $trnscto = "Expense";
                    }
                    else if ($prtyp == "R") {
                        $trnscto = "Rent";
                        $reqamnt = $db->shownamefromidAlt("SUM(rate)","fin_payment_request_rent_details","rnt_rqst_num='$prno' AND payreq_id IN(SELECT pay_request_id FROM fin_all_pay_request WHERE payreq_status='3') LIMIT 1");
                    }
                    else if ($prtyp == "O") {
                        $trnscto = "Others";
                        $reqamnt = $db->shownamefromidAlt("SUM(reqst_amt)","fin_payment_request_others","oreqnum='$prno' AND payreq_id IN(SELECT pay_request_id FROM fin_all_pay_request WHERE payreq_status='3') LIMIT 1");
                    }
                    else if ($prtyp == "SAREQ") {
                        $trnscto = "Salary Advance";
                    }
                    else if ($prtyp == "LAREQ") {
                        $trnscto = "Loan Advance";
                    }
                    else if ($prtyp == "AFREQ") {
                        $trnscto = "Asset Finance";
                    }
                    else if ($prtyp == "SASHP") {
                        $trnscto = "Salary Processing";
                    }
                    else if ($prtyp == "OP") {
                        $trnscto = "Operator";

                        $optrrqstamnt = mysqli_query($con, "SELECT totalamnt FROM `prj_optr_payrqst` WHERE `rqstno`='$prno' AND `pay_request_id` IN (SELECT pay_request_id FROM fin_all_pay_request WHERE payreq_status='3') LIMIT 1");
                        $fetchDetails = mysqli_fetch_object($optrrqstamnt);
                        $reqamnt = $fetchDetails->totalamnt;
                    }
                    if ($prno != '' && ($reqamnt==-1 || (isset($reqamnt) && $reqamnt==$aprvd_trnsc_amt))){    
                        // Main Payment Entry Table Insertion
                        $dtlsqr = mysqli_query($con, "SELECT x.*,y.*, x.id as imprtid FROM `fin_banking_imports` x, `fin_statement_preview` y WHERE x.`preview_id`=y.`id` AND x.`pr_num`='$prno' AND y.`status`='1'");
                        $fthdtls = mysqli_fetch_object($dtlsqr);

                        // Payment Assignment Stat Update
                        $updstat = mysqli_query($con, "UPDATE `fin_banking_imports` SET `is_pay_asgnd`='1' WHERE `id`='$fthdtls->imprtid'");
                        $bnkimprt_id = $fthdtls->imprtid;
                        $statement_id = $fthdtls->preview_id;
                        $bankacc_id = $fthdtls->bnkacc_id;
                        $trnsc_type = $fthdtls->transac_type;
                        $orgnsn_name = $fthdtls->orgnstn_id;
                        $payee_nm = $fthdtls->payee_name;
                        $peinqr = mysqli_query($con, "INSERT INTO `fin_payment_entry` (`bnkimprt_id`, `statement_id`, `bankacc_id`, `preqnum`, `trnsc_type`, `orgnsn_name`, `trnscto`, `payee_nm`, `pay_assgn_stat`, `pay_approval_stat`, `status`) VALUES ('$bnkimprt_id', '$statement_id', '$bankacc_id', '$prno', '$trnsc_type', '$orgnsn_name', '$trnscto', '$payee_nm', '1', '0', '1')");
                        $pentry_last_id = mysqli_insert_id($con);
                        // Payment Entry Sub Tables Insertion
                        if ($pentry_last_id>0) {
                            if ($prtyp == "S") {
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
                            }
                            else if ($prtyp == "ST") {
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
                                $petsplr = mysqli_query($con, "INSERT INTO `fin_payment_entry_supplier` (`payent_id`, `pay_rqst_id`, `suplrnm`, `prj_name`, `ponum`, `podate`, `poamnt`, `pr_numbr`, `subprj_nm`, `bms_name`, `pramnt`, `pr_request_amt`, `pr_paid_amnt`, `trnsrsn`, `trns_rqst_amt`, `trns_paid_amnt`, `status`) VALUES ('$pentry_last_id', '$pay_rqst_id', '$suplrnm', '$prj_name', '$ponum', '$podate', '$poamnt', '', '', '', '', '', '', '$trnsrsn', '$trns_rqst_amt', '$trns_paid_amnt', '1')");
                            }

                            else if ($prtyp == "V") {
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
                                $paid_amnt = $vrdtls->payable_amt;// Approval Amount Against Vendor Payment Request

                                $pevndr = mysqli_query($con, "INSERT INTO `fin_payment_entry_vendor` (`payent_id`, `pay_rqst_id`, `vndrnm`, `prjct_name`, `jobodr_num`, `jobodr_val`, `subprjct_nm`, `bmsnm`, `wrk_dscrptn`, `subprjct_val`, `rqst_amt`, `paid_amnt`, `status`) VALUES ('$pentry_last_id', '$pay_rqst_id', '$vndrnm', '$prjct_name', '$jobodr_num', '$jobodr_val', '$subprjct_nm', '$bmsnm', '$wrk_dscrptn', '$subprjct_val', '$rqst_amt', '$paid_amnt', '1')");
                            }

                            else if ($prtyp == "T") {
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
                            }

                            else if ($prtyp == "G") {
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
                            }

                            else if ($prtyp == "W") {
                                // Withdraw
                                $wdqr = mysqli_query($con, "SELECT * FROM `fin_payment_request_withdraw` WHERE `wreqnum`='$prno'");
                                $wdtls = mysqli_fetch_object($wdqr);

                                $pay_rqst_id = $wdtls->payreq_id;
                                $wdrawer_nm = $wdtls->drwrnm;
                                $withdrw_req_amt = $wdtls->req_amnt;
                                $paid_wd_amt = $aprvd_trnsc_amt; // Approval Amount Against Withdraw Payment Request

                                $pewdr = mysqli_query($con, "INSERT INTO `fin_payment_entry_owner_withdraw` (`payent_id`, `pay_rqst_id`, `wdrawer_nm`, `withdrw_req_amt`, `paid_wd_amt`, `status`) VALUES ('$pentry_last_id', '$pay_rqst_id', '$wdrawer_nm', '$withdrw_req_amt', '$paid_wd_amt', '1')");
                            }

                            else if ($prtyp == "C") {
                                // Collection
                                $clctnqr = mysqli_query($con, "SELECT * FROM `fin_payment_request_collection` WHERE `creqnum`='$prno'");
                                $ctndtls = mysqli_fetch_object($clctnqr);

                                $pay_rqst_id = $ctndtls->payreq_id;
                                $debtor_typ = $ctndtls->dbtr_typ;
                                $clientnm = $ctndtls->client_nm;
                                $col_req_amt = $ctndtls->rqst_amnt;
                                $paid_col_amt = $aprvd_trnsc_amt;

                                $pecol = mysqli_query($con, "INSERT INTO `fin_payment_entry_collection` (`payent_id`, `pay_rqst_id`, `debtor_typ`, `clientnm`, `col_req_amt`, `paid_col_amt`, `status`) VALUES ('$pentry_last_id', '$pay_rqst_id', '$debtor_typ', '$clientnm', '$col_req_amt', '$paid_col_amt', '1')");
                            }

                            else if ($prtyp == "E") {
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

                                $pecol = mysqli_query($con, "INSERT INTO `fin_payment_entry_expense` (`payent_id`, `pay_rqst_id`, `expns_for`, `exp_for_empcode`, `prjct`, `sub_prjct`, `bmsnm`, `expreqno`, `exp_req_amt`, `paid_exp_amt`, `status`) VALUES ('$pentry_last_id', '$pay_rqst_id', '$expns_for', '$exp_for_empcode', '$prjct', '$sub_prjct', '$bmsnm', '$req_no', '$exp_req_amt', '$paid_exp_amt', '1')");
                            }

                            else if ($prtyp == "R") {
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
                                $rent_req_amt = $rntdtls->ttl_rate;
                                $paid_rent_amt = $aprvd_trnsc_amt;

                                $pernt = mysqli_query($con, "INSERT INTO `fin_payment_entry_rent` (`payent_id`, `pay_rqst_id`, `orgnstn`, `rent_yr`, `rnt_month`, `rent_typ`, `purpose`, `rnt_code`, `rnt_dt`, `client`, `prjct`, `sub_prj`, `rent_req_amt`, `paid_rent_amt`, `status`) VALUES ('$pentry_last_id', '$pay_rqst_id', '$orgnstn', '$rent_yr', '$rnt_month', '$rent_typ', '$purpose', '$rnt_code', '$rnt_dt', '$client', '$prjct', '$sub_prj', '$rent_req_amt', '$paid_rent_amt', '1')");
                            }

                            else if ($prtyp == "SAREQ") {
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
                            }

                            else if ($prtyp == "LAREQ") {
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
                            }

                            else if ($prtyp == "AFREQ") {
                                // Loan Advance
                                $loanadqr = mysqli_query($con, "SELECT * FROM `hr_assetfinance_request` WHERE `af_req_id`='$prno'");
                                $ladtls = mysqli_fetch_object($loanadqr);

                                $af_req_id = $ladtls->af_req_id;
                                $name_id = $ladtls->name_id;
                                $purpose = $ladtls->purpose;
                                $message = $ladtls->message;
                                $astfinl_id = $ladtls->astfinl_id;
                                $afl_amount = $aprvd_trnsc_amt;

                                $peloan = mysqli_query($con, "INSERT INTO `fin_payment_entry_asset_fin` (`payent_id`, `af_req_id`, `name_id`, `afl_amount`, `purpose`, `message`, `astfinl_id`, `status`) VALUES ('$pentry_last_id', '$af_req_id', '$name_id', '$afl_amount', '$purpose', '$message', '$astfinl_id', '1')");
                            }

                            else if ($prtyp == "SASHP") {
                                // Loan Advance
                                $loanadqr = mysqli_query($con, "SELECT t2.*, t1.* FROM hr_employee_salary_processing t1 INNER JOIN hr_employee_salary_report t2 ON t1.`id` = t2.`unique_id` WHERE t2.req_id = '$prno' AND t1.`f_appr`='2' AND t1.`status`='1'");
                                $ladtls = mysqli_fetch_object($loanadqr);

                                $benif_acc = $ladtls->emp_id;
                                $orgname = $ladtls->org_nm;
                                $location = $ladtls->location_id;
                                $month = $ladtls->month;
                                $message = $ladtls->message;
                                $paid_amnt = $ladtls->aprvd_trnsc_amt;

                                $empsqaf = mysqli_query($con, "INSERT INTO `fin_payment_entry_sal_pro` (`payent_id`, `sp_req_id`, `benif_acc`, `orgname`, `location`, `month`, `sp_amount`,`sp_remarks`, `status`) VALUES ('$pentry_last_id', '$prno', '$benif_acc', '$orgname', '$location', '$month','$paid_amnt', '', '1')");
                            }
                            else if ($prtyp == "O") {
                                // Others
                                $othrqr = mysqli_query($con, "SELECT * FROM `fin_payment_request_others` WHERE `oreqnum`='$prno'");
                                $othrdtls = mysqli_fetch_object($othrqr);

                                $pay_rqst_id = $othrdtls->payreq_id;
                                $othrhd = $othrdtls->othrhead;
                                $particlr = $othrdtls->prtclr;
                                $othr_req_amt = $othrdtls->reqst_amt;
                                $paid_othr_amt = $aprvd_trnsc_amt;

                                $pecol = mysqli_query($con, "INSERT INTO `fin_payment_entry_others` (`payent_id`, `pay_rqst_id`, `othrhd`, `particlr`, `othr_req_amt`, `paid_othr_amt`, `status`) VALUES ('$pentry_last_id', '$pay_rqst_id', '$othrhd', '$particlr', '$othr_req_amt', '$paid_othr_amt', '1')");
                            }

                            else if ($prtyp == "OP"){
                                
                            }

                            $msg = "Payments Have Been Auto-Assigned";
                        }
                      // End of Payment Entry Sub Tables Insertion
                    }

                    unset($reqamnt);
                }
            }
        }
    }
    else {
        // Reject
        $updtqr = mysqli_query($con, "UPDATE `fin_statement_preview` SET `is_approved`='2' WHERE `id`='$prvw_id'");

        if ($updtqr) {
        $msg = "Bank Statement Has Been Rejected";
        }
    }

    header( "refresh:1;url=mngimprtstmnt.php" );
}
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>View Bank Statement: Suryam Group</title>

    <!-- Bootstrap Core CSS -->
    <link href="../css/bootstrap.min.css" rel="stylesheet">

    <!-- MetisMenu CSS -->
    <link href="../css/metisMenu.min.css" rel="stylesheet">

    <!-- Timeline CSS -->
    <link href="../css/timeline.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="../css/startmin.css" rel="stylesheet">

    <!-- Morris Charts CSS -->
    <link href="../css/morris.css" rel="stylesheet">

    <!-- Custom Fonts -->
    <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->

    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->

    <!--[if lt IE 9]>

    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>

    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>

    <![endif]-->

    <!-- jQuery -->
    <script src="../js/jquery.min.js"></script>

    <!-- Bootstrap Core JavaScript -->
    <script src="../js/bootstrap.min.js"></script>

    <link rel="shortcut icon" href="../images/favicon.png" />

    <!--Clock-->
    <script src="../js/clock.js" type="text/javascript"></script>
    <!--//Clock-->

    <script>
      $(document).ready(function() { 
        startclock ();
      })
    </script>

  </head>

  <body>
    <div id="wrapper">
      <!-- Navigation -->
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
        <?php require_once('../header.php'); // include Header Portion ?>
        <?php require_once('../menu.php'); // include Menu Portion ?>
      </nav>

      <?php
        $id = $_GET['id'];
        $sql_fetch = mysqli_query($con,"SELECT x.*, y.organisation, z.accnm, a.fullname FROM `fin_statement_preview` x, `prj_organisation` y, `fin_bankaccount` z, `mstr_emp` a WHERE x.`orgnstn_id`=y.`id` AND x.`bnkacc_id`=z.`id` AND x.`upload_by`=a.`id` AND x.`status`='1' AND x.`id`='$id'");
        $fetch = mysqli_fetch_object($sql_fetch);
      ?>

      <div id="page-wrapper">
    		<div class="row">
          <div class="col-lg-12">
            <div class="col-lg-12">
              <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;">Uploaded Bank Statement Details</h3>
            </div>
          </div>
          <!-- /.col-lg-12 -->
        </div>
        <!-- /.row -->

        <div class="row">
        <!-- Body Starts Here -->

      		<span style="float:right;">
            <button onClick='<?php if(isset($msg)) { echo 'javascript:history.go(-2)';} else{ echo 'javascript:history.go(-1)';}?>' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
          </span>

          <?php if(isset($msg)) { echo "<i style=color:#33D15B;>"."<strong>".$msg."</strong>"."</i>"; } ?>

          <div class="row" style="margin: auto;">
            <fieldset>
              <legend><h5><b style="color: #148c98; margin-left: 20px;">Details</b></h5></legend>
              <div class="col-lg-12">
                <div class="row">
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>Statement Upload Date: </label>
                      <?php echo $fetch->upload_dt; ?>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>Under Organisation: </label>
                      <?php echo $fetch->organisation; ?>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>Bank Account Name: </label>
                      <?php echo $fetch->accnm; ?>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>Uploaded By: </label>
                      <?php echo $fetch->fullname; ?>
                    </div>
                  </div>
                  <div class="col-lg-12">
                    <div class="form-group">
                      <label>Approval Status: </label>
                      <?php if ($fetch->is_approved == 0) { echo "<span style='font-weight: bold; color: red;'>Not Approved</span>";} else { echo "<span style='font-weight: bold; color: green;'>Approved</span>"; } ?>
                    </div>
                  </div>
                </div>
              </div>

              <legend><h6><b style="color: #e58815; margin-left: 20px;">Statement Details</b></h6></legend>
              <div class="panel-body">
                <div class="table-responsive">
                  <table class="table table-striped table-bordered" id="bnkaccs">
                    <thead>
                      <tr>
                        <th>#</th>
                        <th>Transaction Date</th>
                        <th>Payment Request No.</th>
                        <th>Account No.</th>
                        <th>Amount Type</th>
                        <th>Amount</th>
                        <th>Payee Name</th>
                        <th>Description</th>
                        <th>Reference</th>
                      </tr>
                    </thead>
                    <tbody>
                    <?php 
                      $prvwid = $fetch->id;
                      $rcdqr = mysqli_query($con, "SELECT * FROM `fin_statement_details` WHERE `preview_id`='$prvwid'");
                      $q = 1;
                      while ($fthrcd = mysqli_fetch_object($rcdqr)) {
                    ?>
                      <tr>
                        <td><?php echo $q; ?></td>
                        <td><?php echo $fthrcd->transac_dt; ?></td>
                        <td><?php echo $fthrcd->pr_num; ?></td>
                        <td><?php echo $fthrcd->account_num; ?></td>
                        <td><?php echo $fthrcd->transac_type; ?></td>
                        <td><?php echo $fthrcd->transac_amt; ?></td>
                        <td><?php echo $fthrcd->payee_name; ?></td>
                        <td><?php echo $fthrcd->dscrptn; ?></td>
                        <td><?php echo $fthrcd->reference; ?></td>
                      </tr>
                    <?php $q++; } ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </fieldset>

          <?php //if (($fetch->is_approved == 0) && ($fetch->upload_by != $_SESSION['ERP_SESS_ID'])) { ?>
          <?php if (($fetch->is_approved == 0) && ($_SESSION['ERP_SESS_ID']==43)) { ?>
            <div id="aprvl" style="text-align: center;">
              <a href="vwstatement.php?id=<?php echo $_GET['id']; ?>&aprvl=1" class="btn btn-xs btn-success" name="aprvstmnt" id="aprvstmnt" onclick="confirm('Are You Sure, You Want To Approve This Bank Statement?');">Approve</a>
              <a href="vwstatement.php?id=<?php echo $_GET['id']; ?>&aprvl=2" class="btn btn-xs btn-danger" name="rjctstmnt" id="rjctstmnt" onclick="confirm('Are You Sure, You Want To Reject This Bank Statement?');">Reject</a>
            </div>
          <?php } ?>
          </div>
	        <!-- //Body Ends Here -->

        </div>
        <!-- /.row -->
      </div>
      <!-- /#page-wrapper -->

    <?php require_once('../footer.php'); ?>
    </div>
    <!-- /#wrapper -->

    <!-- Metis Menu Plugin JavaScript -->
    <script src="../js/metisMenu.min.js"></script>

    <!-- Custom Theme JavaScript -->
    <script src="../js/startmin.js"></script>

  </body>
</html>
