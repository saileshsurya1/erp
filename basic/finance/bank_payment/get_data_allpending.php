<?php
require_once('../../auth.php');
require_once('../../config.php');
include('payfunction.php');
if (session_id() == "") {
    session_start();
}
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);

$sessionid = $_SESSION['ERP_SESS_ID'];
$limit = $_POST['limit'];
$page = 1;
if ($_POST['page']) {
    if ($_POST['page'] > 1) {
        $start = (($_POST['page'] - 1) * $limit);
        $page = $_POST['page'];
    } else {
        $start = 0;
    }
} else if (isset($_SESSION['pgNum'])) {
    if ($_POST['start'] == 0) {
        $start = 0;
    } else {
        $start = (($_SESSION['pgNum'] - 1) * $limit);
        $page = $_SESSION['pgNum'];
    }
} else {
    $start = 0;
}
$response = array();
$query = $_POST['query'];
$pageName = $_POST['pageName'];
if ($pageName == '') {
    $pageName = $_SESSION['pageName'];
} else {
    $_SESSION['pageName'] = $pageName;
}


$_SESSION['maxRow'] = $limit;
$_SESSION['pgNum'] = $page;
$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';

$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);
$statement = mysqli_query($con, $filter_query);
$total_filter_data = mysqli_num_rows($statement);
$output = "";
$output1 = "";

function manualAssignmentDone($con, $reqno)
{
    $check = mysqli_query($con, "SELECT 1 FROM fin_payment_entry fpe INNER JOIN fin_banking_imports fbi ON fpe.bankingimpid = fbi.id WHERE fpe.preqnum = '$reqno' AND fpe.pay_approval_stat != '6' LIMIT 1");
    return mysqli_num_rows($check) > 0;
}

if ($pageName == "expreq") {
    if ($total_data > 0) {
        $st = $start + 1;
        while ($fetch = mysqli_fetch_object($statement)) {
            // Basic details
            $emp_fullname = getDtls($con, 'fullname', 'mstr_emp', 'id', $fetch->req_by);
            $orgname      = getDtls($con, 'organisation', 'prj_organisation', 'id', $fetch->prj_org_id);
            $dateformat   = getDateFormat($con);
            $dts          = date($dateformat, strtotime($fetch->created_on));
            // Get subtype IDs only once (cache outside loop if possible)
            // static $subtypes = null;
            // $subtypes = getSubtypeIds($con,mstr_emp);
            // if ($subtypes === null) {
            //     $subtypeids = [];
            //     $subtypedetails = mysqli_query($con, "SELECT id FROM fin_grouping_subtype WHERE lnkwith = 'mstr_emp'");
            //     while ($row = mysqli_fetch_object($subtypedetails)) {
            //         $subtypeids[] = $row->id;
            //     }
            //     $subtypes = implode(',', $subtypeids);
            // }
            //Beneficiary details
            $bene_id = mysqli_real_escape_string($con, $fetch->beneficiary);
            $benedeatils = getBeneficiaryDetails($con, $bene_id, 'mstr_emp');
            $emp_account_no = $benedeatils->account_no ? $benedeatils->account_no : 'Not Available';
            $bankname = $benedeatils->banknm ? $benedeatils->banknm : 'Not Available';
            $ifsccode = $benedeatils->domtic_ifsc ? $benedeatils->domtic_ifsc : 'Not Available';
            $branchname = $benedeatils->branchnam ? $benedeatils->branchnam : 'Not Available';
            $subtyname  = $benedeatils ? (getDtls($con, 'subtypenm', 'fin_grouping_subtype', 'id', $benedeatils->subtype) ?: 'Not Available') : 'Not Available';
            $benecode = $benedeatils->benecode ? $benedeatils->benecode : 'Not Available';
            // Beneficiary Name
            // $benificiary_name = 'Not Available';
            // if (!empty($benedeatils->beneficiary_nm)) {
            //     $sql = mysqli_query($con,"SELECT lnkwith, col_nm FROM fin_grouping_subtype WHERE id='".$benedeatils->subtype."' LIMIT 1");
            //     if ($res = mysqli_fetch_object($sql)) {
            //         $gtbnficiary = mysqli_query($con, "SELECT id, {$res->col_nm} FROM {$res->lnkwith} WHERE id='".$benedeatils->beneficiary_nm."' LIMIT 1");
            //         if ($fthbnficiary = mysqli_fetch_object($gtbnficiary)) {
            //             $benificiary_name = $fthbnficiary->{$res->col_nm};
            //         }
            //     }
            // }
            $benificiary_name = getBeneficiaryName($con, $benedeatils);
            //Check assignment duplicacy (use EXISTS instead of COUNT for efficiency)
            $manualCheck = mysqli_query($con, "SELECT 1 FROM fin_payment_entry fpe INNER JOIN fin_banking_imports fbi ON fpe.bnkimprt_id = fbi.id WHERE fpe.preqnum = '{$fetch->req_no}' AND fpe.pay_approval_stat != '6' LIMIT 1");
            $hasManualAssignment = mysqli_num_rows($manualCheck) > 0;
            //Output HTML row
            if ($result->emergency_pay == '1') {
                $output .= '<tr class="text-center" style="background-color: #00e5ff !important">';
            } else {
                $output .= '<tr class="text-center">';
            }
            $output .= '<td>' . $st . '</td>'
                . '<td>' . $orgname . '</td>'
                . '<td class="highlighted">' . $fetch->req_no . '</td>'
                . '<td>' . $dts . '</td>'
                . '<td>' . $emp_fullname . '</td>'
                . '<td>' . $fetch->fullname . '</td>'
                . '<td>' . $fetch->purpose . '</td>'
                . '<td class="highlighted">&#x20B9 ' . $fetch->total_amount . '</td>'
                . '<td class="highlighted">' . $emp_account_no . '</td>'
                . '<td class="highlighted">' . $benificiary_name . '</td>'
                . '<td>' . $bankname . '</td>'
                . '<td>' . $branchname . '</td>'
                . '<td>' . $ifsccode . '</td>'
                . '<td class="highlighted">' . $subtyname . '</td>'
                . '<td class="highlighted">' . $benecode . '</td>'
                . '<td nowrap style="vertical-align: middle;">';

            if ($hasManualAssignment) {
                $output .= '<span style="color:Red; font-size:12px">Manual Assignment Done</span>';
            } elseif ($fetch->payment_status == '0' && ($sessionid == '520' || $sessionid == '20' || $sessionid == '87')) {
                $output .= '<a class="btn btn-primary mr-1" data-toggle="modal" data-target="#payment_request_details" onclick="paymentDetailsfunction(\'' . $fetch->mainid . '\',\'Expense\',\'online\',\'' . $fetch->req_no . '\')" style="cursor:pointer; font-size:12px">Pay Now</a>';
                
                $output .= '<a class="btn btn-danger mr-1" onclick="reject_Detailsfunction(\'' . $fetch->mainid . '\', \'' . $fetch->mainid . '\', \'Expense\', \'' . $fetch->req_no . '\')" style="cursor:pointer; font-size:12px">Reject</a>';
            }

            $output .= '</td></tr>';
            $st++;
        }
    }
} else if ($pageName == 'sup' || $pageName == 'supTra' || $pageName == 'vend' || $pageName == 'trans' || $pageName == 'othr') {
    if ($total_data > 0) {
        $i = $start + 1;

        while ($result = mysqli_fetch_object($statement)) {

            $stat = $result->payreq_status;
            $requestfor = $result->payreqfor;
            $reqid = $result->reqid;
            $fin_all_pay_id = $result->id; //-- Fin All Payment Main Id

            if ($result->currency == '' || $result->currency == 'INR') {
                $currency =  'Rs';
            } else if ($result->currency == 'USD') {
                $currency =  '$';
            } else if ($result->currency == 'EURO') {
                $currency = '€';
            } else if ($result->currency == 'GBP') {
                $currency = '£';
            } else if ($result->currency == 'CNY') {
                $currency = '¥';
            }
            if ($requestfor == "Supplier") {
                $splrqr = mysqli_query($con, "SELECT x.*,y.supplier_name,y.id as beneid,z.pname FROM `fin_payment_request_supplier` x, `prj_supplier` y, `prj_project` z WHERE x.`splrnm`=y.`id` AND x.`prjctnm`=z.`id` AND x.`payreq_id`='$result->pay_request_id'");
                $fthsplr = mysqli_fetch_object($splrqr);
                $cre_to = $fthsplr->supplier_name;
                $bene_id = $fthsplr->beneid; // beneficiary id
                $prjname = $fthsplr->pname;
                if ($result->organisation_id == '0') {
                    $po_num = $fthsplr->po_num;
                    $organisation_id = getDtls($con, 'org_id', 'prj_po_order', 'po_no', $po_num);
                } else {
                    $organisation_id = $result->organisation_id;
                }
                $url = 'finance/payapproval_supplier.php';

                $statusdetails = mysqli_query($con, "SELECT x.* FROM `fin_online_payment_details` x WHERE request_num ='" . $fetch->reqid . "'  and x.`request_for`= 'Supplier'");
                $onlindeatils = mysqli_fetch_object($statusdetails);
                $iblr = $onlindeatils->IBLRefNo;
                // Check sub type
                // $subtypedetails = mysqli_query($con, "SELECT x.`id` FROM `fin_grouping_subtype` x WHERE lnkwith LIKE 'prj_supplier'");
                // $subtypeids = [];

                // while ($fetchddd = mysqli_fetch_object($subtypedetails)) {
                //     //do something
                //     $subtypeids[] = $fetchddd->id;
                // }
                // $subtypes = implode(',', $subtypeids);
                if ($pageName == 'supTra') {
                    $getTransAmountQry = mysqli_query($con, "SELECT trans_req FROM `fin_payment_request_supplier_transport` WHERE payreq_id ='$result->pay_request_id'");
                    $SupplrTrnsAmount = 0;

                    while ($fetchTramnt = mysqli_fetch_object($getTransAmountQry)) {
                        //do something
                        $SupplrTrnsAmount = $fetchTramnt->trans_req;
                    }
                    $requestAmount  = $SupplrTrnsAmount;
                } else {
                    $requestAmount  = $result->payreq_amt;
                }
                $benedeatils = getBeneficiaryDetails($con, $bene_id, 'prj_supplier');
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
                $vnqr = mysqli_query($con, "SELECT x.*,y.*,z.id as beneid,z.vendor_name,a.pname,b.spname,c.sub_bms FROM `fin_payment_request_vendor` x, `fin_payment_request_vendor_subprj` y, `prj_vendor` z, `prj_project` a, `prj_subproject` b, $bmstable c WHERE x.`id`=y.`vndr_req_id` AND x.`vendornm`=z.`id` AND x.`prjnm`=a.`id` AND y.`subprjid`=b.`id` AND y.`bmsid`=c.`id` AND x.`payreq_id`='$result->pay_request_id'");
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

                $statusdetails = mysqli_query($con, "SELECT x.* FROM `fin_online_payment_details` x WHERE request_num ='" . $fetch->reqid . "'  and x.`request_for`= 'Vendor'");
                $onlindeatils = mysqli_fetch_object($statusdetails);
                $iblr = $onlindeatils->IBLRefNo;

                // Check sub type
                // $subtypedetails = mysqli_query($con, "SELECT x.`id` FROM `fin_grouping_subtype` x WHERE lnkwith LIKE 'prj_vendor'");
                // $subtypeids = [];

                // while ($fetchddd = mysqli_fetch_object($subtypedetails)) {
                //     //do something
                //     $subtypeids[] = $fetchddd->id;
                // }
                // $subtypes = implode(',', $subtypeids);
                $benedeatils = getBeneficiaryDetails($con, $bene_id, 'prj_vendor');
                $emp_account_no = $benedeatils->account_no ? $benedeatils->account_no : 'Not Available';
                $bankname = $benedeatils->banknm ? $benedeatils->banknm : 'Not Available';
                $ifsccode = $benedeatils->domtic_ifsc ? $benedeatils->domtic_ifsc : 'Not Available';
                $branchname = $benedeatils->branchnam ? $benedeatils->branchnam : 'Not Available';
                $subtyname = getDtls($con, 'subtypenm', 'fin_grouping_subtype', 'id', $benedeatils->subtype);
                $subtyname = $subtyname ? $subtyname : 'Not Available';
                //== Benificiary name
                $benificiary_name = getBeneficiaryName($con, $benedeatils);
            } elseif ($requestfor == "Transporter") {
                //$tnsprtqr = mysqli_query($con, "SELECT x.*, y.id as beneid,y.transport_name, z.pname, a.spname, b.sub_bms FROM `fin_payment_request_transporter` x, `prj_transport` y, `prj_project` z, `prj_subproject` a, `prj_sub_bms` b WHERE x.`trnsprtnm`=y.`id` AND x.`prjid`=z.`id` AND x.`subprj_id`=a.`id` AND x.`bms_id`=b.`id` AND x.`payreq_id`='$result->pay_request_id'");
                $tnsprtqr = mysqli_query($con, "SELECT x.*, y.id as beneid,y.transport_name, z.pname, a.spname FROM `fin_payment_request_transporter` x, `prj_transport` y, `prj_project` z, `prj_subproject` a WHERE x.`trnsprtnm`=y.`id` AND x.`prjid`=z.`id` AND x.`subprj_id`=a.`id` AND x.`payreq_id`='$result->pay_request_id'");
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
                $statusdetails = mysqli_query($con, "SELECT x.* FROM `fin_online_payment_details` x WHERE request_num ='" . $fetch->reqid . "'  and x.`request_for`= 'Transporter'");
                $onlindeatils = mysqli_fetch_object($statusdetails);
                $iblr = $onlindeatils->IBLRefNo;
                $benedeatils = getBeneficiaryDetails($con, $bene_id, 'prj_transport');
                $emp_account_no = $benedeatils->account_no ? $benedeatils->account_no : 'Not Available';
                $bankname = $benedeatils->banknm ? $benedeatils->banknm : 'Not Available';
                $ifsccode = $benedeatils->domtic_ifsc ? $benedeatils->domtic_ifsc : 'Not Available';
                $branchname = $benedeatils->branchnam ? $benedeatils->branchnam : 'Not Available';
                $subtyname = getDtls($con, 'subtypenm', 'fin_grouping_subtype', 'id', $benedeatils->subtype);
                $subtyname = $subtyname ? $subtyname : 'Not Available';
                //== Benificiary name
                $benificiary_name = getBeneficiaryName($con, $benedeatils);
            } elseif ($requestfor == "Others") {
                $othrqr = mysqli_query($con, "SELECT x.*,z.pname,y.subtypenm FROM `fin_payment_request_others` x,`prj_project` z, `fin_grouping_subtype` y WHERE x.`othrhead`=y.`id`AND x.`prjid`= z.`id` AND x.`payreq_id`='$result->pay_request_id'");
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

                $statusdetails = mysqli_query($con, "SELECT x.* FROM `fin_online_payment_details` x WHERE request_num ='" . $fetch->reqid . "'  and x.`request_for`= 'Others'");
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
            if ($result->is_multiple_prnum == 0) {
                $pr_num = $result->pr_num;
            } else {
                $prnums = explode('#', $result->pr_num);
                $pr_num =  $prnums[0] . ' - ' . end($prnums);
            }
            //check assignment duplicacy
            if ($result->request_for == 'Supplier') {
                $detaisl = mysqli_query($con, "SELECT `id` FROM `fin_payment_entry` WHERE preqnum  LIKE '%" . $pr_num . "%' AND pay_approval_stat !='6'");
                $detais2 = mysqli_query($con, "SELECT `id` FROM `fin_banking_imports` WHERE pr_num LIKE '%" . $pr_num . "%'");
            } else {
                $detaisl = mysqli_query($con, "SELECT `id` FROM `fin_payment_entry` WHERE preqnum = '" . $pr_num . "' AND pay_approval_stat !='6'");
                $detais2 = mysqli_query($con, "SELECT `id` FROM `fin_banking_imports` WHERE pr_num = '" . $pr_num . "'");
            }
            if ($result->emergency_pay == '1') {
                $output .= '<tr class="text-center" style="background-color: #00e5ff !important">';
            } else {
                $output .= '<tr class="text-center">';
            }
            $output .= '<td class="text-center">' . $i . '</td>
            <td class="text-center">' . $orgname . '</td>
            <td>' . $pr_num . '</td>
            <td>' . $result->fullname . '</td>
            <td>' . $result->payreqdt . '</td>
            <td>' . (($cre_to == '') ? "Not Found" : $cre_to) . '</td>
            <td>' . (($prjname == '') ? 'Not Found' : $prjname) . '</td>';
            if ($requestfor == "Supplier") {
                $output .= '<td class="text-right">' . $requestAmount . '</td>';
            } else {
                $output .= '<td class="text-right">' . $result->payreq_amt . '</td>';
            }
            $output .= '<td class="highlighted">' . $emp_account_no . '</td>
            <td class="highlighted">' . $benificiary_name . '</td>
            <td>' . $bankname . '</td>
            <td>' . $branchname . '</td>
            <td>' . $ifsccode . '</td>
            <td class="highlighted">' . $subtyname . '</td>
            <td>';
            if (mysqli_num_rows($detaisl) > '0' || mysqli_num_rows($detais2) > '0') {
                $output .= '<span style="color:Red; font-size:12px">Manual Assignment Done</span>';
            } else {
                if ($result->payment_status == '0' && ($sessionid == '520' || $sessionid == '20' || $sessionid == '87')) {
                    $output .= '<a class="btn btn-primary mr-1" data-toggle="modal" data-target="#payment_request_details" onclick="paymentDetailsfunction(\'' . $reqid . '\', \'' . $requestfor . '\', \'online\', \'\', \'' . $pr_num . '\')" style="cursor:pointer; font-size:12px">Pay Now</a>';
                    
                    $output .= '<a class="btn btn-danger mr-1" onclick="reject_Detailsfunction(\'' . $reqid . '\', \'' . $fin_all_pay_id . '\', \'' . $requestfor . '\', \'' . $pr_num . '\')" style="cursor:pointer; font-size:12px">Reject</a>';
                    
                } else if ($sessionid == '520' || $sessionid == '87') {
                    $output .= '<a class="btn btn-primary mr-1" data-toggle="modal" data-target="#payment_request_details" onclick="paymentDetailsfunction(\'' . $reqid . '\', \'' . $requestfor . '\', \'online\', \'\', \'' . $pr_num . '\')" style="cursor:pointer; font-size:12px">Pay Now</a>';
                    
                    $output .= '<a class="btn btn-danger mr-1" onclick="reject_Detailsfunction(\'' . $reqid . '\', \'' . $fin_all_pay_id . '\', \'' . $requestfor . '\', \'' . $pr_num . '\')" style="cursor:pointer; font-size:12px">Reject</a>';
                }
            }


            $output .= '</td>
        </tr>';

            $i++;
        }
    }
} else if ($pageName == 'ren') {
    if ($total_data > 0) {
        $i = $start + 1;
        while ($result = mysqli_fetch_object($statement)) {
            $payreq_id = $result->payreq_id;
            $rentdetailsid = $result->rentdetailsid;
            $requestfor = $result->request_for;
            $statusdetails = mysqli_query($con, "SELECT x.* FROM `fin_online_payment_details` x WHERE request_num ='" . $rentdetailsid . "'  and x.`request_for`= 'Rent'");
            $onlindeatils = mysqli_fetch_object($statusdetails);
            $iblr = $onlindeatils->IBLRefNo;
            $customer_id = $onlindeatils->customer_id;
            $rnt_rqst_num = $result->rnt_rqst_num . ' (' . $result->rnt_code . ')';
            $fullname = $result->fullname;
            $pname = $result->pname . ' (' . $result->spname . ')';
            $payreq_dt = date(getDateFormat($con), strtotime($result->payreq_dt));
            $companyname = getDtls($con, 'companynm', 'prj_creditor', 'id', $result->client);
            $orgname = $result->organisation;
            $benedeatils = getBeneficiaryDetails($con, $result->client, prj_creditor);
            $emp_account_no = $benedeatils->account_no ? $benedeatils->account_no : 'Not Available';
            $bankname = $benedeatils->banknm ? $benedeatils->banknm : 'Not Available';
            $ifsccode = $benedeatils->domtic_ifsc ? $benedeatils->domtic_ifsc : 'Not Available';
            $branchname = $benedeatils->branchnam ? $benedeatils->branchnam : 'Not Available';
            $subtyname = getDtls($con, 'subtypenm', 'fin_grouping_subtype', 'id', $benedeatils->subtype);
            $subtyname = $subtyname ? $subtyname : 'Not Available';
            //== Benificiary name
            $benificiary_name = getBeneficiaryName($con, $benedeatils);
            //check assignment duplicacy
            $detaisl = mysqli_query($con, "SELECT `id` FROM `fin_payment_entry` WHERE preqnum = '" . $rnt_rqst_num . "' AND pay_approval_stat !='6'");
            $detais2 = mysqli_query($con, "SELECT `id` FROM `fin_banking_imports` WHERE pr_num = '" . $rnt_rqst_num . "'");
            if ($result->emergency_pay == '1') {
                $output .= '<tr class="text-center" style="background-color: #00e5ff !important">';
            } else {
                $output .= '<tr class="text-center">';
            }
            $output .= '<td class="text-center">' . $i . '</td>
            <td class="text-center">' . $orgname . '</td>
            <td>' . $rnt_rqst_num . '</td>
            <td>' . $payreq_dt . '</td>
            <td>' . $fullname . '</td>
            <td>' . (($companyname == '') ? "Not Found" : $companyname) . '</td>
            <td>' . (($pname == '') ? 'Not Found' : $pname) . '</td>
            <td class="text-right">' . $currency . '.' . $result->particularrate . '</td>
            
            <td class="highlighted">' . $emp_account_no . '</td>
            <td class="highlighted">' . $benificiary_name . '</td>
            <td>' . $bankname . '</td>
            <td>' . $branchname . '</td>
            <td>' . $ifsccode . '</td>
            <td class="highlighted">' . $subtyname . '</td>
            <td>';
            if (mysqli_num_rows($detaisl) > '0' || mysqli_num_rows($detais2) > '0') {
                $output .= '<span style="color:Red; font-size:12px">Manual Assignment Done</span>';
            } else {
                if ($result->payment_status == '0' && in_array($sessionid, ['520', '20', '87'])) {
                    $output .= '<a class="btn btn-primary mr-1"  data-toggle="modal"  data-target="#payment_request_details"  onclick="paymentDetailsfunction(\'' . $rentdetailsid . '\', \'' . $requestfor . '\', \'online\', \'\', \'' . $rnt_rqst_num . '\')"  style="cursor:pointer; font-size:12px"> Pay Now </a>';
                    $output .= '<a class="btn btn-danger mr-1" onclick="reject_Detailsfunction(\'' . $payreq_id . '\', \'' . $rentdetailsid . '\', \'' . $requestfor . '\', \'' . $result->rnt_rqst_num . '\')" style="cursor:pointer; font-size:12px">Reject</a>';
                }
            }


            $output .= '</td>
        </tr>';

            $i++;
        }
    }
} else if ($pageName == 'optr') {
    if ($total_data > 0) {
        $i = $start + 1;
        while ($result = mysqli_fetch_object($statement)) {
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
                $range = '<b style="color:red;">(' . $parts[0] . ')</b>';
            } else {
                $range = '<b style="color:red;">(' . $parts[0] . ' - ' . end($parts) . ')</b>';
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
            //--check assignment duplicacy
            $detaisl = mysqli_query($con, "SELECT `id` FROM `fin_payment_entry` WHERE preqnum = '" . $rnt_rqst_num . "' AND pay_approval_stat !='6'");
            $detais2 = mysqli_query($con, "SELECT `id` FROM `fin_banking_imports` WHERE pr_num = '" . $rnt_rqst_num . "'");
            if ($result->emergency_pay == '1') {
                $output .= '<tr class="text-center" style="background-color: #00e5ff !important">';
            } else {
                $output .= '<tr class="text-center">';
            }
            
            $output .= '<td class="text-center">' . $i . '</td>
            <td class="text-center">' . $orgname . '</td>
            <td>' . $rnt_rqst_numData . '</td>
            <td>' . $payreq_dt . '</td>
            <td>' . $fullname . '</td>
            <td>' . (($operatorname == '') ? "Not Found" : $operatorname) . '</td>
            <td>' . (($pname == '') ? 'Not Found' : $pname) . '</td>
            <td class="text-right">' . $currency . '.' . $result->rqst_amount . '</td>
            <td class="highlighted">' . $emp_account_no . '</td>
            <td class="highlighted">' . $benificiary_name . '</td>
            <td>' . $bankname . '</td>
            <td>' . $branchname . '</td>
            <td>' . $ifsccode . '</td>
            <td class="highlighted">' . $subtyname . '</td>
            <td>';
            if (mysqli_num_rows($detaisl) > '0' || mysqli_num_rows($detais2) > '0') {
                $output .= '<span style="color:Red; font-size:12px">Manual Assignment Done</span>';
            } else {
                if ($result->payment_status == '0' && in_array($sessionid, ['520', '20', '87'])) {
                    $output .= '<a class="btn btn-primary mr-1"  data-toggle="modal"  data-target="#payment_request_details"  onclick="paymentDetailsfunction(\'' . $optrdetails_mainId . '\', \'' . $requestfor . '\', \'online\', \'\', \'' . $rnt_rqst_num . '\')"  style="cursor:pointer; font-size:12px"> Pay Now </a>';
                    
                    $output .= '<a class="btn btn-danger mr-1" onclick="reject_Detailsfunction(\'' . $payreq_id . '\', \'' . $optrdetails_mainId . '\', \'' . $requestfor . '\', \'' . $result->rqstno . '\')" style="cursor:pointer; font-size:12px">Reject</a>';
                }
            }


            //$output .= '<a class="btn btn-primary mr-1"  data-toggle="modal"  data-target="#payment_request_details"  onclick="paymentDetailsfunction(\'' . $optrdetails_mainId . '\', \'' . $requestfor . '\', \'online\', \'\', \'' . $rnt_rqst_num . '\')"  style="cursor:pointer; font-size:12px"> Pay Now </a>
            $output .= '</td>
        </tr>';

            $i++;
        }
    }
} else if ($pageName == "hrreq") {
    if ($total_data > 0) {
        $st = $start + 1;
        while ($allfetch = mysqli_fetch_object($statement)) {
            $month = explode("-", $allfetch->month);
            $orgname = getDtls($con, 'organisation', 'prj_organisation', 'id', $allfetch->org_nm);
            $locationname = getDtls($con, 'lname', 'hr_location', 'id', $allfetch->loc_id);
            $dept_name = getDtls($con, 'dept_name', 'hr_department', 'id', $allfetch->dept_id);
            $allquery1 = mysqli_query($con, "SELECT COUNT(*) as numemp FROM `hr_employee_salary_report` WHERE `unique_id`='$allfetch->id'");
            $allfetch1 = mysqli_fetch_object($allquery1);
            $totalesi = $allfetch->total_esi_emye + $allfetch->total_esi_empr;
            $ftchamt = mysqli_query($con, "SELECT SUM(`meta_value`) FROM `hr_employee_total_deduction` WHERE req_id='$allfetch->id'");
            $ftchamtrs = mysqli_fetch_object($ftchamt);
            $deduction = $ftchamtrs->meta_value + $allfetch->total_s_adv + $allfetch->total_l_adv + $allfetch->total_ast_fin;
            if ($result->emergency_pay == '1') {
                $output .= '<tr class="text-center" style="background-color: #00e5ff !important">';
            } else {
                $output .= '<tr class="text-center">';
            }
            $output .= '<td>' . $st . '</td>';
            $output .= '<td>' . date('d/m/Y', strtotime($allfetch->created_on)) . '</td>';
            $output .= '<td>' . $month[0] . '</td>';
            $output .= '<td>' . date('F', mktime(0, 0, 0, $month[1], 10)) . '</td>';
            $output .= '<td>' . $orgname . '</td>';
            $output .= '<td>' . $locationname . '</td>';
            $output .= '<td>' . $dept_name . '</td>';
            $output .= '<td>' . $allfetch1->numemp . '</td>';
            $output .= '<td>' . $allfetch->total_gross . '</td>';
            $output .= '<td>' . $allfetch->total_epf . '</td>';
            $output .= '<td>' . $totalesi . '</td>';
            $output .= '<td &#8377;>' . $deduction . '</td>';
            $output .= '<td>' . $allfetch->total_net . '</td>';
            $output .= '<td><a href="viewempsalarynt.php?id=' . $allfetch->id . '">View</a></td>';
            $output .= '</tr>';
            $st++;
        }
    }
}

$end = $limit * $page;
$string = "Showing " . $start . " to " . $end . " of " . $total_data . " entries";

$output1 .= '
<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">' . $string . '</div>
<div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
    <div class="pagination-container">
        <nav>
            <ul class="pagination">';

$total_links = ceil($total_data / $limit);
$sr_flink = '';
$sa_llink = '';
$previous_link = '';
$next_link = '';
$page_link = '';
$range = 2; // Number of pages to show before and after the current page

if ($total_links > ($range * 2)) {
    if ($page < $range + 1) {
        for ($count = 1; $count <= ($range * 2); $count++) {
            $page_array[] = $count;
        }
        $page_array[] = '...';
        $page_array[] = $total_links;
    } else {
        $end_limit = $total_links - $range;
        if ($page > $end_limit) {
            $page_array[] = 1;
            $page_array[] = '...';
            for ($count = $end_limit - ($range * 2); $count <= $total_links; $count++) {
                $page_array[] = $count;
            }
        } else {
            $page_array[] = 1;
            $page_array[] = '...';
            for ($count = $page - $range; $count <= $page + $range; $count++) {
                $page_array[] = $count;
            }
            $page_array[] = '...';
            $page_array[] = $total_links;
        }
    }
} else {
    for ($count = 1; $count <= $total_links; $count++) {
        $page_array[] = $count;
    }
}
for ($count = 0; $count < count($page_array); $count++) {
    if ($page == $page_array[$count]) {
        $wi = 'active';
        $page_link .= '
    <li class="page-item active">
      <a class="page-link" href="#" data-page="' . $page_array[$count] . '">' . $page_array[$count] . ' <span class="sr-only">(current)</span></a>
    </li>
    ';

        $previous_id = $page_array[$count] - 1;
        if ($previous_id > 0) {
            $sr_flink = '<li class="page-item "><a class="page-link" href="javascript:void(0)" data-page_number="1" onClick="navPage(1, \'' . $pageName . '\')">First</a></li>';
            $previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $previous_id . '" onClick="navPage(' . $previous_id . ' , \'' . $pageName . '\')">Previous</a></li>';
        } else {
            $sr_flink = '<li class="page-item active"> <a class="page-link" href="#">First</a></li>';
            $previous_link = '<li class="page-item disabled" ><a class="page-link" href="#">Previous</a></li>';
        }
        $next_id = $page_array[$count] + 1;

        if ($next_id >= $total_links) {
            $next_link = '<li class="page-item disabled"><a class="page-link" href="">Next</a></li>';
            $sa_llink = '<li class="page-item active"><a class="page-link" href="">Last</a></li>';
        } else {
            $sa_llink = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ' , \'' . $pageName . '\')">Last</a></li>';
            $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $next_id . '" onClick="navPage(' . $next_id . ', \'' . $pageName . '\')">Next</a></li>';
        }
    } else {
        if ($page_array[$count] == '...') {
            $page_link .= '<li class="page-item disabled"><a class="page-link" href="#">...</a></li>';
        } else {
            $sa_llink = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ', \'' . $pageName . '\')">Last</a></li>';
            $page_link .= '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ', \'' . $pageName . '\')">' . $page_array[$count] . '</a></li>';
        }
    }
}
$output1 .= $sr_flink . $previous_link . $page_link . $next_link . $sa_llink;
$output1 .= '</ul>
        </nav>
    </div>
</div>';

$response["tbl"] = $output;

$response["pgHtml"] = $output1;
$response["pagneNum"] = $pageName;


echo json_encode($response);
