<?php 
    ob_start();
    $filename = $_POST['pageName'];
    //$filename = "Bank_Statement_Dasbord_List.csv";
    header("Content-Description: File Transfer");
    header("Content-Disposition: attachment; filename=$filename");
    header("Content-Type: application/csv");
    header("Pragma: no-cache");
    header("Expires: 0");

    require_once('../../../../auth.php'); 
    require_once('../../../../config.php');  
    require_once('../payfunction.php');
    error_reporting(E_ALL);
    
    $action = $_REQUEST['action'];
    //==== For expense =====
    if($action == "expreq_list"){

        $output = fopen('php://output', 'w');

        $lineData = ["Sl. No.","Organisation Name","Request No","Request Date","Request By", "Request To", "Purpose","Total Amount","Beneficiary Account","Beneficiary Name","Beneficiary Bank","Bank Branch","Ifsc Code","Beneficiary Sub Type","Beneficiary Code"];

        fputcsv($output, $lineData);
        
        $sessionid = $_SESSION['ERP_SESS_ID'];
        
        $test      = $_POST['query'];
       
        $result = mysqli_query($con, $test);
        $total_data = mysqli_num_rows($result);

        if ($total_data > 0) {
            
            $i = 1;
            while ($fetch = mysqli_fetch_object($result)) {
                // Basic details
                $emp_fullname = getDtls($con, 'fullname', 'mstr_emp', 'id', $fetch->req_by);
                $orgname      = getDtls($con, 'organisation', 'prj_organisation', 'id', $fetch->prj_org_id);
                $dateformat   = getDateFormat($con);
                $dts          = date($dateformat, strtotime($fetch->created_on));
                
                //Beneficiary details
                $bene_id = mysqli_real_escape_string($con, $fetch->beneficiary);
                $benedeatils = getBeneficiaryDetails($con, $bene_id, mstr_emp);
                $emp_account_no = $benedeatils->account_no ? $benedeatils->account_no : 'Not Available';
                $bankname = $benedeatils->banknm ? $benedeatils->banknm : 'Not Available';
                $ifsccode = $benedeatils->domtic_ifsc ? $benedeatils->domtic_ifsc : 'Not Available';
                $branchname = $benedeatils->branchnam ? $benedeatils->branchnam : 'Not Available';
                $subtyname  = $benedeatils ? (getDtls($con, 'subtypenm', 'fin_grouping_subtype', 'id', $benedeatils->subtype) ?: 'Not Available') : 'Not Available';
                $benecode = $benedeatils->benecode ? $benedeatils->benecode : 'Not Available';
                
                $benificiary_name = getBeneficiaryName($con, $benedeatils);

                
                $lineData = [$i,$orgname, $fetch->req_no, $dts, $emp_fullname, $fetch->fullname, $fetch->purpose, $fetch->total_amount, $emp_account_no, $benificiary_name, $bankname, $branchname, $ifsccode, $subtyname, $benecode];

            
                fputcsv($output, $lineData);
                $i++;

            }
        }
        fclose($output);
        ob_end_flush();
        exit();
    } else if ($action == 'sup' || $action == 'supTra' || $action == 'vend' || $action == 'trans' || $action == 'othr') {
        $output = fopen('php://output', 'w');

        $lineData = ["Sl. No.","Organisation Name","Request No","Request Date","Request By", "Request To", "Project Name","Total Amount","Beneficiary Account","Beneficiary Name","Beneficiary Bank","Bank Branch","Ifsc Code","Beneficiary Sub Type"];

        fputcsv($output, $lineData);
        
        $sessionid = $_SESSION['ERP_SESS_ID'];
        
        $test      = $_POST['query'];
       
        $get_val = mysqli_query($con, $test);
        $total_data = mysqli_num_rows($get_val);

        if ($total_data > 0) {
            
            $i = 1;
            while ($result = mysqli_fetch_object($get_val)) {
                $pay_request_id= $result->pay_request_id;
                $stat          = $result->payreq_status;
                $requestfor    = $result->payreqfor;
                $reqid         = $result->reqid;
                $currency_data = $result->currency;

                if ($currency_data == '' || $currency_data == 'INR') {
                    $currency =  'Rs';
                } else if ($currency_data == 'USD') {
                    $currency =  '$';
                } else if ($currency_data == 'EURO') {
                    $currency = '€';
                } else if ($currency_data == 'GBP') {
                    $currency = '£';
                } else if ($currency_data == 'CNY') {
                    $currency = '¥';
                } 
                //---Supplier 
                if ($requestfor == "Supplier") {

                    $splrqr = mysqli_query($con, "SELECT x.*,y.supplier_name,y.id as beneid,z.pname FROM `fin_payment_request_supplier` x JOIN `prj_supplier` y ON x.`splrnm`=y.`id` JOIN `prj_project` z ON x.`prjctnm`=z.`id` WHERE x.`payreq_id`='$pay_request_id'");
                    $fthsplr = mysqli_fetch_object($splrqr);
                    $cre_to  = $fthsplr->supplier_name;
                    $bene_id = $fthsplr->beneid; // beneficiary id
                    $prjname = $fthsplr->pname;
                    if ($result->organisation_id == '0') {
                        $po_num = $fthsplr->po_num;
                        $organisation_id = getDtls($con, 'org_id', 'prj_po_order', 'po_no', $po_num);
                    } else {
                        $organisation_id = $result->organisation_id;
                    }
                    $url = 'finance/payapproval_supplier.php';

                    $statusdetails = mysqli_query($con, "SELECT x.* FROM `fin_online_payment_details` x WHERE request_num ='" . $reqid . "'  and x.`request_for`= 'Supplier'");
                    $onlindeatils = mysqli_fetch_object($statusdetails);
                    $iblr = $onlindeatils->IBLRefNo;

                    if ($action == 'supTra') { 
                        $getTransAmountQry = mysqli_query($con, "SELECT trans_req FROM `fin_payment_request_supplier_transport` WHERE payreq_id ='$pay_request_id'");
                        $SupplrTrnsAmount = 0;

                        while ($fetchTramnt = mysqli_fetch_object($getTransAmountQry)) {
                            //do something
                            $SupplrTrnsAmount = $fetchTramnt->trans_req;
                        }
                        $requestAmount  = $SupplrTrnsAmount;
                    } else {
                        $requestAmount  = $result->payreq_amt;
                    }
                    $benedeatils = getBeneficiaryDetails($con, $bene_id, prj_supplier);
                    $emp_account_no = $benedeatils->account_no ? $benedeatils->account_no : 'Not Available';
                    $bankname = $benedeatils->banknm ? $benedeatils->banknm : 'Not Available';
                    $ifsccode = $benedeatils->domtic_ifsc ? $benedeatils->domtic_ifsc : 'Not Available';
                    $branchname = $benedeatils->branchnam ? $benedeatils->branchnam : 'Not Available';
                    $subtyname = getDtls($con, 'subtypenm', 'fin_grouping_subtype', 'id', $benedeatils->subtype);
                    $subtyname = $subtyname ? $subtyname : 'Not Available';
                    //== Get Benificiary name
                    $benificiary_name = getBeneficiaryName($con, $benedeatils);

                } elseif ($requestfor == "Vendor") {

                    $jobreqdtls = mysqli_query($con, "SELECT * FROM `prj_joborder_req` WHERE `jon`='$result->order_num'");
                    $jobdtls = mysqli_fetch_object($jobreqdtls);
                    $job_type = $jobdtls->joborder_type;
                    if ($job_type == 2 || $job_type == 3 || $job_type == 6) {
                        $bmstable = 'prj_sub_bms_rate';
                    } else {
                        $bmstable = 'prj_sub_bms';
                    }
                    $vnqr = mysqli_query($con, "SELECT x.*,y.*,z.id as beneid,z.vendor_name,a.pname,b.spname,c.sub_bms FROM `fin_payment_request_vendor` x, `fin_payment_request_vendor_subprj` y, `prj_vendor` z, `prj_project` a, `prj_subproject` b, $bmstable c WHERE x.`id`=y.`vndr_req_id` AND x.`vendornm`=z.`id` AND x.`prjnm`=a.`id` AND y.`subprjid`=b.`id` AND y.`bmsid`=c.`id` AND x.`payreq_id`='$pay_request_id'");
                    $fthvndrs = mysqli_fetch_object($vnqr);
                    $cre_to = $fthvndrs->vendor_name;
                    $bene_id = $fthvndrs->beneid; // beneficiary id
                    $prjname = $fthvndrs->pname;
                    if ($result->organisation_id == '0') {
                        $organisation_id = getDtls($con, 'orgn', 'prj_joborder_req', 'jon', $result->order_num);
                    } else {
                        $organisation_id = $result->organisation_id;
                    }
                    $url = 'finance/payapproval_vendor.php';

                    $statusdetails = mysqli_query($con, "SELECT x.* FROM `fin_online_payment_details` x WHERE request_num ='" . $reqid . "'  and x.`request_for`= 'Vendor'");
                    $onlindeatils = mysqli_fetch_object($statusdetails);
                    $iblr = $onlindeatils->IBLRefNo;

                    $benedeatils = getBeneficiaryDetails($con, $bene_id, prj_vendor);
                    $emp_account_no = $benedeatils->account_no ? $benedeatils->account_no : 'Not Available';
                    $bankname = $benedeatils->banknm ? $benedeatils->banknm : 'Not Available';
                    $ifsccode = $benedeatils->domtic_ifsc ? $benedeatils->domtic_ifsc : 'Not Available';
                    $branchname = $benedeatils->branchnam ? $benedeatils->branchnam : 'Not Available';
                    $subtyname = getDtls($con, 'subtypenm', 'fin_grouping_subtype', 'id', $benedeatils->subtype);
                    $subtyname = $subtyname ? $subtyname : 'Not Available';
                    //== Benificiary name
                    $benificiary_name = getBeneficiaryName($con, $benedeatils);

                } elseif ($requestfor == "Transporter") {
                    $tnsprtqr = mysqli_query($con, "SELECT x.*, y.id as beneid,y.transport_name, z.pname, a.spname FROM `fin_payment_request_transporter` x, `prj_transport` y, `prj_project` z, `prj_subproject` a WHERE x.`trnsprtnm`=y.`id` AND x.`prjid`=z.`id` AND x.`subprj_id`=a.`id` AND x.`payreq_id`='$pay_request_id'");
                    $fthtrns = mysqli_fetch_object($tnsprtqr);
                    $cre_to = $fthtrns->transport_name;
                    $bene_id = $fthtrns->beneid;
                    $prjname = $fthtrns->pname;
                    if ($result->organisation_id == '0') {
                        $po_num = $fthtrns->po_no;
                        $organisation_id = getDtls($con, 'org_id', 'prj_po_order', 'po_no', $po_num);
                    } else {
                        $organisation_id = $result->organisation_id;
                    }

                    $url = 'finance/payapproval_transporter.php';

                    $statusdetails = mysqli_query($con, "SELECT x.* FROM `fin_online_payment_details` x WHERE request_num ='" . $reqid . "'  and x.`request_for`= 'Transporter'");
                    $onlindeatils = mysqli_fetch_object($statusdetails);
                    $iblr = $onlindeatils->IBLRefNo;
                    $benedeatils = getBeneficiaryDetails($con, $bene_id, prj_transport);
                    $emp_account_no = $benedeatils->account_no ? $benedeatils->account_no : 'Not Available';
                    $bankname = $benedeatils->banknm ? $benedeatils->banknm : 'Not Available';
                    $ifsccode = $benedeatils->domtic_ifsc ? $benedeatils->domtic_ifsc : 'Not Available';
                    $branchname = $benedeatils->branchnam ? $benedeatils->branchnam : 'Not Available';
                    $subtyname = getDtls($con, 'subtypenm', 'fin_grouping_subtype', 'id', $benedeatils->subtype);
                    $subtyname = $subtyname ? $subtyname : 'Not Available';
                    //== Benificiary name
                    $benificiary_name = getBeneficiaryName($con, $benedeatils);

                } elseif ($requestfor == "Others") {
                    $othrqr = mysqli_query($con, "SELECT x.*,z.pname,y.subtypenm FROM `fin_payment_request_others` x,`prj_project` z, `fin_grouping_subtype` y WHERE x.`othrhead`=y.`id`AND x.`prjid`= z.`id` AND x.`payreq_id`='$pay_request_id'");
                    $fthothr = mysqli_fetch_object($othrqr);
                    if ($fthothr->prtclr != 0) {
                        $sql = mysqli_query($con, "SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$fthothr->othrhead'");
                        $res = mysqli_fetch_object($sql);
                        $lnkwith = $res->lnkwith;
                        $col_nm = $res->col_nm;

                        $prclrid = $fthothr->prtclr;
                        $gtprtclr = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith WHERE `id`='$prclrid'");
                        $fthprtclr = mysqli_fetch_object($gtprtclr);
                        $cre_to = $fthprtclr->$col_nm;
                    } else {
                        $cre_to = "Not Available";
                    }
                    $prjname = $fthothr->pname ? $fthothr->pname : "Not Available";
                    $organisation_id = $result->organisation_id;
                    $url = 'finance/payapproval_others.php';

                    $statusdetails = mysqli_query($con, "SELECT x.* FROM `fin_online_payment_details` x WHERE request_num ='" . $reqid . "'  and x.`request_for`= 'Others'");
                    $onlindeatils = mysqli_fetch_object($statusdetails);
                    $iblr = $onlindeatils->IBLRefNo;
                    $subtypes = $fthothr->othrhead;
                    $bene_id = $fthothr->prtclr;
                    $beneficiarydetails = mysqli_query($con, "SELECT x.`account_no`,x.`beneficiary_nm`,x.`banknm`,x.`branchnam`,x.`domtic_ifsc`,x.`subtype`,x.`benecode` FROM `fin_beneficiary_accuntdtls` x WHERE x.`subtype` IN ($subtypes) AND `beneficiary_nm` = '" . $bene_id . "' AND x.`primry_ac_stus` = '1' AND x.`apvl_status` = '1'");
                    $benedeatils = mysqli_fetch_object($beneficiarydetails);
                    $emp_account_no = $benedeatils->account_no ? $benedeatils->account_no : 'Not Available';
                    $bankname = $benedeatils->banknm ? $benedeatils->banknm : 'Not Available';
                    $ifsccode = $benedeatils->domtic_ifsc ? $benedeatils->domtic_ifsc : 'Not Available';
                    $branchname = $benedeatils->branchnam ? $benedeatils->branchnam : 'Not Available';
                    $subtyname = getDtls($con, 'subtypenm', 'fin_grouping_subtype', 'id', $benedeatils->subtype);
                    $subtyname = $subtyname ? $subtyname : 'Not Available';
                    //== Benificiary name
                    $benificiary_name = getBeneficiaryName($con, $benedeatils);
                }
                $orgname = getDtls($con, 'organisation', 'prj_organisation', 'id', $organisation_id); //get organisation name
                
                $pr_num = $result->pr_num;
                //check assignment duplicacy
                // if ($result->request_for == 'Supplier') {
                //     $detaisl = mysqli_query($con, "SELECT `id` FROM `fin_payment_entry` WHERE preqnum  LIKE '%" . $pr_num . "%' AND pay_approval_stat !='6'");
                //     $detais2 = mysqli_query($con, "SELECT `id` FROM `fin_banking_imports` WHERE pr_num LIKE '%" . $pr_num . "%'");
                // } else {
                    $detaisl = mysqli_query($con, "SELECT `id` FROM `fin_payment_entry` WHERE preqnum = '" . $pr_num . "' AND pay_approval_stat !='6'");
                    $detais2 = mysqli_query($con, "SELECT `id` FROM `fin_banking_imports` WHERE pr_num = '" . $pr_num . "'");
                //}

                $cre_to_data = (($cre_to == '') ? "Not Found" : $cre_to);
                $prjname_data = (($prjname == '') ? 'Not Found' : $prjname);
                if ($requestfor == "Supplier") {
                    $total_amount_data = $requestAmount;
                } else {
                    $total_amount_data = $result->payreq_amt;
                }

                $lineData = [$i,$orgname, $pr_num, $result->fullname,$result->payreqdt,$cre_to_data,$prjname_data,$total_amount_data,$emp_account_no,$benificiary_name,$bankname,$branchname, $ifsccode, $subtyname];

            
                fputcsv($output, $lineData);
                $i++;

            }
        }
        fclose($output);
        ob_end_flush();
        exit();
    }else if ($action == 'ren') {
        $output = fopen('php://output', 'w');

        $lineData = ["Sl. No.","Organisation Name","Request No","Request Date","Request By", "Request To", "Project Name","Total Amount","Beneficiary Account","Beneficiary Name","Beneficiary Bank","Bank Branch","Ifsc Code","Beneficiary Sub Type"];

        fputcsv($output, $lineData);
        
        $sessionid = $_SESSION['ERP_SESS_ID'];
        
        $test      = $_POST['query'];
       
        $get_val = mysqli_query($con, $test);
        $total_data = mysqli_num_rows($get_val);

        if ($total_data > 0) {
            
            $i = 1;
            while ($result = mysqli_fetch_object($get_val)) {
                
                $payreq_id     = $result->payreq_id;
                $rentdetailsid = $result->rentdetailsid;
                $requestfor    = $result->request_for;
                $statusdetails = mysqli_query($con, "SELECT x.* FROM `fin_online_payment_details` x WHERE request_num ='" . $rentdetailsid . "'  and x.`request_for`= 'Rent'");
                $onlindeatils = mysqli_fetch_object($statusdetails);
                $iblr         = $onlindeatils->IBLRefNo;
                $customer_id  = $onlindeatils->customer_id;
                $rnt_rqst_num = $result->rnt_rqst_num . ' (' . $result->rnt_code . ')';
                $fullname     = $result->fullname;
                $pname        = $result->pname . ' (' . $result->spname . ')';
                $payreq_dt    = date(getDateFormat($con), strtotime($result->payreq_dt));
                $companyname  = getDtls($con, 'companynm', 'prj_creditor', 'id', $result->client);
                $orgname      = $result->organisation;
                $benedeatils  = getBeneficiaryDetails($con, $result->client, prj_creditor);
                $emp_account_no= $benedeatils->account_no ? $benedeatils->account_no : 'Not Available';
                $bankname     = $benedeatils->banknm ? $benedeatils->banknm : 'Not Available';
                $ifsccode     = $benedeatils->domtic_ifsc ? $benedeatils->domtic_ifsc : 'Not Available';
                $branchname   = $benedeatils->branchnam ? $benedeatils->branchnam : 'Not Available';
                $subtyname    = getDtls($con, 'subtypenm', 'fin_grouping_subtype', 'id', $benedeatils->subtype);
                $subtyname    = $subtyname ? $subtyname : 'Not Available';
                //== Benificiary name
                $benificiary_name = getBeneficiaryName($con, $benedeatils);

                $companyname_data = (($companyname == '') ? "Not Found" : $companyname);
                $pname_data       = (($pname == '') ? 'Not Found' : $pname);

                $lineData = [$i,$orgname, $rnt_rqst_num, $payreq_dt, $fullname, $companyname_data, $pname_data,$result->particularrate,$emp_account_no,$benificiary_name,$bankname,$branchname,$ifsccode,$subtyname];

            
                fputcsv($output, $lineData);
                $i++;

            }
        }
        fclose($output);
        ob_end_flush();
        exit();
    }else if ($action == 'optr') {
        $output = fopen('php://output', 'w');

        $lineData = ["Sl. No.","Organisation Name","Request No","Request Date","Request By", "Request To", "Project Name","Total Amount","Beneficiary Account","Beneficiary Name","Beneficiary Bank","Bank Branch","Ifsc Code","Beneficiary Sub Type"];

        fputcsv($output, $lineData);
        
        $sessionid = $_SESSION['ERP_SESS_ID'];
        
        $test      = $_POST['query'];
       
        $get_val = mysqli_query($con, $test);
        $total_data = mysqli_num_rows($get_val);

        if ($total_data > 0) {
            
            $i = 1;
            while ($result = mysqli_fetch_object($get_val)) {
                $payreq_id          = $result->pay_request_id;
                $optrdetails_mainId = $result->optrdetails_mainId;
                $requestfor         = $result->request_for;
                $statusdetails= mysqli_query($con, "SELECT x.IBLRefNo,x.customer_id FROM `fin_online_payment_details` x WHERE request_num ='" . $optrdetails_mainId . "'  and x.`request_for`= 'Operator'");
                $onlindeatils = mysqli_fetch_object($statusdetails);
                $iblr         = $onlindeatils->IBLRefNo;
                $customer_id  = $onlindeatils->customer_id;
                
                $pr           = $result->pr_num;
                $parts        = explode('#', $pr);
                if (count($parts) == 1) {
                    $range = '(' . $parts[0] . ')';
                } else {
                    $range = '(' . $parts[0] . ' - ' . end($parts) . ')';
                }

                $rnt_rqst_numData = $result->rqstno . ' ' . $range;;
                
                $rnt_rqst_num = $result->rqstno;
                $fullname     = $result->fullname;
                $pname        = $result->pname . ' (' . $result->spname . ')';
                $payreq_dt    = date(getDateFormat($con), strtotime($result->payreq_dt));
                $orgname      = $result->organisation;
                $operatorname = $result->operatorname;
                
                $benedeatils = getBeneficiaryDetails($con, $result->optrmstrId, prj_optr_master);
                $emp_account_no = $benedeatils->account_no ? $benedeatils->account_no : 'Not Available';
                $bankname = $benedeatils->banknm ? $benedeatils->banknm : 'Not Available';
                $ifsccode = $benedeatils->domtic_ifsc ? $benedeatils->domtic_ifsc : 'Not Available';
                $branchname = $benedeatils->branchnam ? $benedeatils->branchnam : 'Not Available';
                $subtyname = getDtls($con, 'subtypenm', 'fin_grouping_subtype', 'id', $benedeatils->subtype);
                $subtyname = $subtyname ? $subtyname : 'Not Available'; 
                //== Benificiary name
                $benificiary_name = getBeneficiaryName($con, $benedeatils);

                $operatorname_data = (($operatorname == '') ? "Not Found" : $operatorname);
                $pname_data       = (($pname == '') ? 'Not Found' : $pname); 

                $lineData = [$i,$orgname, $rnt_rqst_numData, $payreq_dt, $fullname, $operatorname_data,$pname_data,$result->totalamnt,$emp_account_no,$benificiary_name,$bankname,$branchname,$ifsccode,$subtyname];

            
                fputcsv($output, $lineData);
                $i++;

            }
        }
        fclose($output);
        ob_end_flush();
        exit();
    }
?>