<?php
require_once('../../config.php');
include_once('../../mpdf/mpdf/mpdf.php');
include('../../approvalmatrixfunction.php');

$bimpid = !empty($_GET['bimpid']) ? $_GET['bimpid'] : null;
$entry_table_id = !empty($_GET['peid']) ? $_GET['peid'] : null;

if (!$bimpid || !$entry_table_id) {
    die("Missing Parameters");
}

$getimps = mysqli_query($con, "SELECT x.*, x.`id` as bnkimpid, y.*, y.`id` as stmntid, z.accnm, a.organisation, b.id AS empid, b.fullname,c.trnscto,c.preqnum,c.confirmation_stage,c.confirmation_status,c.pay_approval_stat,c.frst_apprv FROM `fin_banking_imports` x, `fin_statement_preview` y, `fin_bankaccount` z, `prj_organisation` a, `mstr_emp` b, `fin_payment_entry` c WHERE c.`bnkimprt_id`= x.`id` AND x.`preview_id`=y.`id` AND y.`bnkacc_id`=z.`id` AND y.`orgnstn_id`=a.`id` AND y.`upload_by`=b.`id` AND y.`status`='1' AND x.`id`='" . $bimpid . "'");
$fetchimps = mysqli_fetch_object($getimps);
$url = 'finance/bankassign/confirmation_approval.php';
$menuid = getMenuById($con, $url);
$total_aprv_stage = getTotalapprovalstage($con, $menuid);
$stage = $fetchimps->confirmation_stage;
$confirmation_status = $fetchimps->confirmation_status;
$request_amount = '';
$gettable = 'payment_assign_cnfm_htry';
$colfield1 = 'parent_id';
$colfield2 = 'stat_msg_by';
$colfield3 = 'status';
$project_id = '';
$subproj_id = '';
$stageColumnHistory = "aprvstg";
$created_by = $fetchimps->frst_apprv;
$dept_id = getdeptid($con, $created_by);
$refdata1 = $entry_table_id;
$approver_query = mysqli_query($con, "SELECT `stat_msg_by` FROM payment_assign_cnfm_htry WHERE  parent_id = '$entry_table_id' AND `status` = '4' ORDER BY `created_on` DESC LIMIT 1");
$approver = mysqli_fetch_object($approver_query);
$hold_byid = $approver->stat_msg_by;
$orgn_id = '';
$action_button_show = checkbutton($con, $menuid, $stage, $confirmation_status, $project_id, $subproj_id, $dept_id, $request_amount, $gettable, $colfield1, $refdata1, $colfield2, $colfield3, $created_by, $stageColumnHistory, $orgn_id);
$empdtls = explode(',', $action_button_show);

$tblid = "id"; // primary key of main table
$refid = $entry_table_id;
$history_chk = mysqli_query($con,"SELECT id FROM payment_assign_cnfm_htry WHERE parent_id = '$entry_table_id'");
if(($fetchimps->pay_approval_stat == '3' || $fetchimps->pay_approval_stat == '2') && mysqli_num_rows($history_chk) == 0){
    $data = 'No history recorded';
}else if ($confirmation_status == 0 || $confirmation_status == 2) {
$data =  payliststatuswith($con, $menuid, $stage, $confirmation_status, $project_id, $subproj_id, $dept_id, $request_amount, $created_by, $gettable, $colfield1, $colfield2, $colfield3, $tblid, $refid, $stageColumnHistory, $orgn_id);
} else {
$data = statuswithother($con, 'payment_assign_cnfm_htry', 'parent_id', $entry_table_id, $confirmation_status, 'stat_msg_by');
}

if($fetchimps->pay_approval_stat == '3' && mysqli_num_rows($history_chk) == 0){
$status = 'Reject';
$color = 'color: red';
}else if($fetchimps->pay_approval_stat == '2' && mysqli_num_rows($history_chk) == 0){
$status = 'Approved';
$color = 'color: green';
}else if ($confirmation_status == '0') {
$status = 'Request Raised';
$color = 'color: Orange';
} elseif ($confirmation_status != '1') {
$status = getstatus($con, 'payment_assign_cnfm_htry', 'parent_id', $entry_table_id, 'stage_remark', 'status');
$color = 'color: Red';
$status = $status;
} elseif ($confirmation_status == '1') {
$status = 'Approved';
$color = 'color: green';
}
// Assigned entry details
$pechkqr = mysqli_query($con, "SELECT * FROM fin_payment_entry WHERE bnkimprt_id='$fetchimps->bnkimpid' AND statement_id='$fetchimps->stmntid'");
$fthpes = mysqli_fetch_object($pechkqr);

// Vendor / Supplier / Transporter fetch
$extraDetails = '';
if ($fthpes->trnscto == "Vendor") {
    $vnqr = mysqli_query($con, "SELECT x.*, y.vendor_name FROM fin_payment_entry_vendor x JOIN prj_vendor y ON x.vndrnm=y.id WHERE x.payent_id='$fthpes->id'");
    $vndr = mysqli_fetch_object($vnqr);
    $extraDetails = "<tr><td>Vendor</td><td>{$vndr->vendor_name}</td></tr>";
}
if ($fthpes->trnscto == "Supplier") {
    $supqr = mysqli_query($con, "SELECT x.*, y.supplier_name 
        FROM fin_payment_entry_supplier x 
        JOIN prj_supplier y ON x.suplrnm=y.id 
        WHERE x.payent_id='" . (int)$fthpes->id . "'");
    $sup = mysqli_fetch_object($supqr);

    $tran_heading = 'Supplier Details';
    $extraDetails = "
        <tr><td>Supplier</td><td>{$sup->supplier_name}</td></tr>
        <tr><td>PO</td><td>{$sup->ponum}</td></tr>
        <tr><td>PO Amount</td><td>" . number_format($sup->poamnt, 2) . "</td></tr>
    ";
}


if ($fthpes->trnscto == "Transporter") {
    $trnqr = mysqli_query($con, "SELECT x.*, y.transport_name FROM fin_payment_entry_transporter x JOIN prj_transport y ON x.trnsprtr_name=y.id WHERE x.payent_id='$fthpes->id'");
    $trn = mysqli_fetch_object($trnqr);
    $extraDetails = "<tr><td>Transporter</td><td>{$trn->transport_name}</td></tr>";
}
if ($fthpes->trnscto == "Employee") {
    $emplqr = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payment_entry_employee` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`payent_id`='$fthpes->id'");
    $fthempls = mysqli_fetch_object($emplqr);
    $tran_heading = 'Employee Details';
    $extraDetails = "<tr><td>Employee Name</td><td>{$fthempls->fullname}</td></tr><tr><td>Employee Code</td><td>{$fthempls->empcode}</td></tr>";
} 
if ($fthpes->trnscto == "Owner Withdraw") {
    $ownrwdqr = mysqli_query($con, "SELECT x.*, y.fullname 
                                    FROM `fin_payment_entry_owner_withdraw` x, `mstr_emp` y 
                                    WHERE x.`owname` = y.`id` 
                                    AND x.`payent_id` = '$fthpes->id'");
    $fthowdtls = mysqli_fetch_object($ownrwdqr);

    $tran_heading = 'Owner Withdraw Details';
    $extraDetails = "
        <tr><td>Name</td><td>{$fthowdtls->fullname}</td></tr>
    ";
}
if ($fthpes->trnscto == "EMI") {
    $emiqr = mysqli_query($con, "SELECT x.*, y.laccn 
                                 FROM `fin_payment_entry_emi` x, `fin_loan` y 
                                 WHERE x.`loanaccno` = y.`id` 
                                 AND x.`payent_id` = '$fthpes->id'");
    $fthemidtls = mysqli_fetch_object($emiqr);

    $tran_heading = 'EMI Details';
    $extraDetails = "
        <tr><td>Loan Account Number</td><td>{$fthemidtls->laccn}</td></tr>
        <tr><td>Issuing Bank/NBFC/Others</td><td>{$fthemidtls->bnknbfco}</td></tr>
    ";
}
if ($fthpes->trnscto == "GST") {
    $gstdqr = mysqli_query($con, "SELECT x.*, y.sname, z.organisation AS org 
                                  FROM `fin_payment_entry_gst` x
                                  JOIN `prj_state` y ON x.`state_nm` = y.`id`
                                  JOIN `prj_organisation` z ON x.`organisation` = z.`id`
                                  WHERE x.`payent_id` = '$fthpes->id'");
    $fthgstdtls = mysqli_fetch_object($gstdqr);

    $tran_heading = 'GST Details';
    $extraDetails = "
        <tr><td>Organisation Name</td><td>{$fthgstdtls->org}</td></tr>
        <tr><td>State</td><td>{$fthgstdtls->sname}</td></tr>
        <tr><td>GSTIN No.</td><td>{$fthgstdtls->gstnum}</td></tr>
    ";
}
if ($fthpes->trnscto == "DD") {
    $pechkqrdd = mysqli_query($con, "SELECT * FROM `fin_payment_entry_dd` WHERE `payent_id`='$fthpes->id'");
    $fthpesdd = mysqli_fetch_object($pechkqrdd);

    // Get DD No
    $ddno = "No Records Found";
    if (!empty($fthpesdd->ddno)) {
        $orgdd = mysqli_query($con, "SELECT dd_no FROM `fin_ddtls` WHERE `id`='{$fthpesdd->ddno}'");
        if (mysqli_num_rows($orgdd) > 0) {
            $fthodd = mysqli_fetch_object($orgdd);
            $ddno = $fthodd->dd_no;
        }
    }

    // Get Expense Reason
    $exprsn = "";
    if (!empty($fthpesdd->exprsn)) {
        $getbmsqr = mysqli_query($con, "SELECT subtypenm FROM `fin_grouping_subtype` WHERE `id`='{$fthpesdd->exprsn}'");
        if ($fthbms = mysqli_fetch_object($getbmsqr)) {
            $exprsn = $fthbms->subtypenm;
        }
    }

    // Get Beneficiary
    $beneficiary = "NA";
    if (!empty($fthpesdd->benificiary) && !empty($fthpesdd->exprsn)) {
        $sql = mysqli_query($con, "SELECT lnkwith,col_nm FROM fin_grouping_subtype WHERE `id`='{$fthpesdd->exprsn}'");
        if ($res = mysqli_fetch_object($sql)) {
            $lnkwith = $res->lnkwith;
            $col_nm  = $res->col_nm;
            if ($col_nm != '') {
                $qury = mysqli_query($con, "SELECT $col_nm FROM $lnkwith WHERE `id`='{$fthpesdd->benificiary}'");
                if ($row = mysqli_fetch_object($qury)) {
                    $beneficiary = $row->$col_nm;
                }
            }
        }
    }

    $tran_heading = 'DD Details';
    $extraDetails = "
        <tr><td>DD No.</td><td>{$ddno}</td></tr>
        <tr><td>Purpose</td><td>{$fthpesdd->purpose}</td></tr>
        <tr><td>Expense Reasons</td><td>{$exprsn}</td></tr>
        <tr><td>Beneficiary</td><td>{$beneficiary}</td></tr>
        <tr><td>Message</td><td>{$fthpesdd->dd_message}</td></tr>
    ";
}
if ($fthpes->trnscto == "FD") {
    $pechkqrfd = mysqli_query($con, "SELECT * FROM `fin_payment_entry_fd` WHERE `payent_id`='$fthpes->id'");
    $fthpesfd = mysqli_fetch_object($pechkqrfd);

    // Get FD No
    $fdno = "No Records Found";
    if (!empty($fthpesfd->fdno)) {
        $orgfd = mysqli_query($con, "SELECT fd_no FROM `fin_fddtls` WHERE `id`='{$fthpesfd->fdno}'");
        if (mysqli_num_rows($orgfd) > 0) {
            $fthofd = mysqli_fetch_object($orgfd);
            $fdno = $fthofd->fd_no;
        }
    }

    $tran_heading = 'FD Details';
    $extraDetails = "
        <tr><td>FD No.</td><td>{$fdno}</td></tr>
        <tr><td>Purpose</td><td>{$fthpesfd->fdpurpose}</td></tr>
        <tr><td>Message</td><td>{$fthpesfd->fd_message}</td></tr>
    ";
}
if ($fthpes->trnscto == "Cheque") {
    $pechkqrchq = mysqli_query($con, "SELECT * FROM `fin_payment_entry_chq` WHERE `payent_id`='$fthpes->id'");
    $fthpeschq = mysqli_fetch_object($pechkqrchq);

    // Get Cheque No
    $chqno = "No Records Found";
    if (!empty($fthpeschq->chqno)) {
        $orgchq = mysqli_query($con, "SELECT chqno FROM `chqissueentry` WHERE `id`='{$fthpeschq->chqno}'");
        if (mysqli_num_rows($orgchq) > 0) {
            $fthochq = mysqli_fetch_object($orgchq);
            $chqno = $fthochq->chqno;
        }
    }

    // Get Client
    $client = "—";
    if (!empty($fthpeschq->chqclient)) {
        $getbmsqr = mysqli_query($con, "SELECT subtypenm FROM `fin_grouping_subtype` WHERE `id`='{$fthpeschq->chqclient}'");
        if (mysqli_num_rows($getbmsqr) > 0) {
            $fthbms = mysqli_fetch_object($getbmsqr);
            $client = $fthbms->subtypenm;
        }
    }

    $tran_heading = 'Cheque Details';
    $extraDetails = "
        <tr><td>Cheque No.</td><td>{$chqno}</td></tr>
        <tr><td>Purpose</td><td>{$fthpeschq->purpose}</td></tr>
        <tr><td>Client</td><td>{$client}</td></tr>
        <tr><td>Message</td><td>{$fthpeschq->chqmessage}</td></tr>
    ";
}
if ($fthpes->trnscto == "Salary Advance") {
    $pechkqrsa = mysqli_query($con, "SELECT * FROM `fin_payment_entry_sal_adv` WHERE `payent_id`='{$fthpes->id}'");
    $fthpessa  = mysqli_fetch_object($pechkqrsa);

    // Get Beneficiary Name
    $beneficiary = "NA";
    if (!empty($fthpessa->fullname_id)) {
        $eq = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE `status`='1' AND `id`='{$fthpessa->fullname_id}'");
        if (mysqli_num_rows($eq) > 0) {
            $egq = mysqli_fetch_object($eq);
            $beneficiary = $egq->fullname;
        }
    }

    $tran_heading = 'Salary Advance Details';
    $extraDetails = "
        <tr><td>Amount</td><td>{$fetchimps->transac_amt}</td></tr>
        <tr><td>Beneficiary A/c</td><td>{$beneficiary}</td></tr>
        <tr><td>Remarks</td><td>{$fthpessa->message}</td></tr>
        <tr><td>ESA ID</td><td>{$fthpessa->esadv_id}</td></tr>
    ";
}
if ($fthpes->trnscto == "Loan Advance") {
    $pechkqrla = mysqli_query($con, "SELECT * FROM `fin_payment_entry_loan_adv` WHERE `payent_id`='{$fthpes->id}'");
    $fthpessa  = mysqli_fetch_object($pechkqrla);

    // Get Beneficiary Name
    $beneficiary = "NA";
    if (!empty($fthpessa->fullname_id)) {
        $eq = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE `status`='1' AND `id`='{$fthpessa->fullname_id}'");
        if (mysqli_num_rows($eq) > 0) {
            $egq = mysqli_fetch_object($eq);
            $beneficiary = $egq->fullname;
        }
    }

    $tran_heading = 'Loan Advance Details';
    $extraDetails = "
        <tr><td>Amount</td><td>{$fthpessa->l_amount}</td></tr>
        <tr><td>Beneficiary A/c</td><td>{$beneficiary}</td></tr>
        <tr><td>Loan ID</td><td>{$fthpessa->loan_id}</td></tr>
        <tr><td>Remarks</td><td>{$fthpessa->message}</td></tr>
    ";
}
if ($fthpes->trnscto == "Asset Finance") {
    $pechkqraf = mysqli_query($con, "SELECT * FROM `fin_payment_entry_asset_fin` WHERE `payent_id`='{$fthpes->id}'");
    $fthpessa  = mysqli_fetch_object($pechkqraf);

    // Get Beneficiary Name
    $beneficiary = "NA";
    if (!empty($fthpessa->name_id)) {
        $eq = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE `status`='1' AND `id`='{$fthpessa->name_id}'");
        if (mysqli_num_rows($eq) > 0) {
            $egq = mysqli_fetch_object($eq);
            $beneficiary = $egq->fullname;
        }
    }

    $tran_heading = 'Asset Finance Details';
    $extraDetails = "
        <tr><td>Amount</td><td>{$fetchimps->transac_amt}</td></tr>
        <tr><td>Beneficiary A/c</td><td>{$beneficiary}</td></tr>
        <tr><td>AF ID</td><td>{$fthpessa->astfinl_id}</td></tr>
        <tr><td>Remarks</td><td>{$fthpessa->message}</td></tr>
    ";
}
if ($fthpes->trnscto == "LC_Processing") {
    // Fetch LC payment entry
    $pechkqrlc = mysqli_query($con, "SELECT * FROM `fin_payment_entry_lc` WHERE `payent_id`='{$fthpes->id}'");
    $salc = mysqli_fetch_object($pechkqrlc);

    // Fetch assigned LC data with supplier, organisation, and employee info
    $query = mysqli_query($con, "
        SELECT x.*, c.`lcnum`, c.`amnt`, y.`organisation`, a.`supplier_name`, b.`fullname` 
        FROM `fin_lcasgn` x
        JOIN `prj_organisation` y ON x.`orgid` = y.`id`
        JOIN `prj_supplier` a ON x.`splrid` = a.`id`
        JOIN `mstr_emp` b ON x.`created_by` = b.`id`
        JOIN `fin_lce` c ON x.`lcnumid` = c.`id`
        WHERE x.`status` = '1' AND x.`lcnumid` = '{$salc->lc_id}'
        ORDER BY x.`id` DESC
    ");
    $fetcheddata = mysqli_fetch_object($query);

    $tran_heading = 'LC Processing Details';

    // Build main LC details table rows
    $extraDetails = "
        <tr><td>LC No.</td><td>{$fetcheddata->lcnum}</td></tr>
        <tr><td>Client</td><td>{$fetcheddata->supplier_name}</td></tr>
        <tr><td>Amount</td><td>{$fetcheddata->amnt}</td></tr>
        <tr><td>Transaction Date</td><td>{$fetcheddata->dt}</td></tr>
    ";

    // Fetch invoice details
    $invoiceDetails = '';
    $sqlquery = mysqli_query($con, "
        SELECT u.*, b.* 
        FROM fin_lcasgn_dtls u
        JOIN fin_payment_entry_lc_inv_charg b ON u.id = b.inv_no
        WHERE b.lcp_id = '{$salc->id}' 
        ORDER BY b.id DESC
    ");
    $sl = 1;
    while ($data = mysqli_fetch_object($sqlquery)) {
        $invc_no = mysqli_query($con, "SELECT * FROM prj_dispatch WHERE unique_id = '{$data->PO_uniq_id}' ORDER BY id DESC");
        $data_invc_no = mysqli_fetch_object($invc_no);
        $invoiceDetails .= "
            <tr>
                <td>{$sl}</td>
                <td>{$data_invc_no->inv_no}</td>
                <td>{$data_invc_no->invc_dte}</td>
                <td>{$data->invcamnt}</td>
            </tr>
        ";
        $sl++;
    }

    // Fetch other charges
    $otherCharges = '';
    $sqlqueryothr = mysqli_query($con, "SELECT * FROM `fin_payment_entry_lc_oth_charg` WHERE `lcp_id`='{$salc->id}' ORDER BY id DESC");
    while ($dataothr = mysqli_fetch_object($sqlqueryothr)) {
        $otherCharges .= "
            <tr>
                <td style='color:blue;' align='right' colspan='2'><label>Other :</label></td>
                <td style='color:blue;' align='right'>{$dataothr->other_crg}</td>
                <td style='color:blue;' align='right'>{$dataothr->other_amt}</td>
            </tr>
        ";
    }

    // Append total row
    $totalRow = "
        <tr>
            <td></td>
            <td style='color:blue;' align='right' colspan='2'><label>Total :</label></td>
            <td style='color:blue;' align='center'>{$salc->total_amt}</td>
        </tr>
    ";
}
if ($fthpes->trnscto == "Salary Processing") {
    // Fetch Salary Processing entry
    $pechkqrsal = mysqli_query($con, "SELECT * FROM `fin_payment_entry_sal_pro` WHERE `payent_id`='{$fthpes->id}'");
    $fthpessal = mysqli_fetch_object($pechkqrsal);

    // Get Beneficiary name
    $benificName = "NA";
    if (!empty($fthpessal->benif_acc)) {
        $eq = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE `status`='1' AND `id`='{$fthpessal->benif_acc}'");
        if (mysqli_num_rows($eq) > 0) {
            $egq = mysqli_fetch_object($eq);
            $benificName = $egq->fullname;
        }
    }

    // Get Location name
    $locationName = "NA";
    if (!empty($fthpessal->location)) {
        $eq = mysqli_query($con, "SELECT lname FROM `hr_location` WHERE `id`='{$fthpessal->location}'");
        if (mysqli_num_rows($eq) > 0) {
            $egq = mysqli_fetch_object($eq);
            $locationName = $egq->lname;
        }
    }

    $tran_heading = 'Salary Processing Details';

    $extraDetails = "
        <tr><td>Amount</td><td>{$fetchimps->transac_amt}</td></tr>
        <tr><td>Beneficiary A/c</td><td>{$benificName}</td></tr>
        <tr><td>Month</td><td>{$fthpessal->month}</td></tr>
        <tr><td>Location</td><td>{$locationName}</td></tr>
        <tr><td>Remarks</td><td>{$fthpessal->sp_remarks}</td></tr>
    ";
}
if ($fthpes->trnscto == "Expense") {
    // Fetch Expense entry
    $pechkqrexp = mysqli_query($con, "SELECT * FROM `fin_payment_entry_expense` WHERE `payent_id`='{$fthpes->id}'");
    $fthpesexp = mysqli_fetch_object($pechkqrexp);

    // Get Employee Name
    $empName = "NA";
    if (!empty($fthpesexp->expns_for)) {
        $eq = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE `status`='1' AND `id`='{$fthpesexp->expns_for}'");
        if (mysqli_num_rows($eq) > 0) {
            $egq = mysqli_fetch_object($eq);
            $empName = $egq->fullname;
        }
    }

    // Get Project
    $projectName = "NA";
    if (!empty($fthpesexp->prjct)) {
        $eq = mysqli_query($con, "SELECT pname FROM `prj_project` WHERE `id`='{$fthpesexp->prjct}'");
        if (mysqli_num_rows($eq) > 0) {
            $egq = mysqli_fetch_object($eq);
            $projectName = $egq->pname;
        }
    }

    // Get Sub-Project
    $subProjectName = "NA";
    if (!empty($fthpesexp->sub_prjct)) {
        $eq = mysqli_query($con, "SELECT spname FROM `prj_subproject` WHERE `id`='{$fthpesexp->sub_prjct}'");
        if (mysqli_num_rows($eq) > 0) {
            $egq = mysqli_fetch_object($eq);
            $subProjectName = $egq->spname;
        }
    }

    // Get Billing Milestone
    $bmsName = "NA";
    if (!empty($fthpesexp->bmsnm)) {
        $eq = mysqli_query($con, "SELECT sub_bms FROM `prj_sub_bms` WHERE `id`='{$fthpesexp->bmsnm}'");
        if (mysqli_num_rows($eq) > 0) {
            $egq = mysqli_fetch_object($eq);
            $bmsName = $egq->sub_bms;
        }
    }
    $tran_heading = 'Expense Details';
    $extraDetails = "
        <tr><td>Expense for</td><td>{$empName}</td></tr>
        <tr><td>Employee Code</td><td>{$fthpesexp->exp_for_empcode}</td></tr>
        <tr><td>Project</td><td>{$projectName}</td></tr>
        <tr><td>Sub-Project</td><td>{$subProjectName}</td></tr>
        <tr><td>Billing Milestone</td><td>{$bmsName}</td></tr>
        <tr><td>Request No</td><td>{$fthpesexp->expreqno}</td></tr>
        <tr><td>Request Amount</td><td>{$fthpesexp->paid_exp_amt}</td></tr>";

    if (!empty($fthpesexp->other_charge)) {
        $extraDetails .= "<tr><td>Other Charges</td><td>{$fthpesexp->other_charge}</td></tr>";
    }
    $extraDetails .= "
        <tr><td>Other Amount</td><td>{$fthpesexp->other_charge_amnt}</td></tr>
        <tr><td>Total Amount</td><td>{$fthpesexp->total_amnt}</td></tr>
    ";
}
if ($fthpes->trnscto == "Loan Assignment") {
    // Fetch Loan Assignment entry
    $pechkqr = mysqli_query($con, "SELECT * FROM `fin_payment_entry_term_loan_oth` WHERE `payent_id`='{$fthpes->id}'");
    $fthpesla = mysqli_fetch_object($pechkqr);

    // Get Other Charges Name
    $othrName = "NA";
    if (!empty($fthpesla->oth_char)) {
        $getheadqr = mysqli_query($con, "SELECT subtypenm FROM `fin_grouping_subtype` WHERE `id`='{$fthpesla->oth_char}'");
        if (mysqli_num_rows($getheadqr) > 0) {
            $othr = mysqli_fetch_object($getheadqr);
            $othrName = $othr->subtypenm;
        }
    }

    // Get Institution Name
    $instName = "NA";
    if (!empty($fthpesla->loan_id)) {
        $res = mysqli_query($con, "SELECT inst_type FROM `fin_loan_master` WHERE `reffno`='{$fthpesla->loan_id}'");
        if (mysqli_num_rows($res) > 0) {
            $row = mysqli_fetch_object($res);
            $instName = $row->inst_type;
        }
    }

    $tran_heading = 'Loan Assignment Details';

    $extraDetails = "
        <tr><td>Loan No.</td><td>{$fthpesla->loan_id}</td></tr>
        <tr><td>Institution Name</td><td>{$instName}</td></tr>
        <tr><td>Type</td><td>{$fthpesla->pay_type}</td></tr>
    ";

    // Include payment details based on pay_type
    if ($fthpesla->pay_type == "EMI") {
        // Fetch EMI details
        $emiRows = "";
        $peid = $_GET['peid'];
        $result = mysqli_query($con, "SELECT * FROM `fin_payment_entry_term_loan` WHERE `payent_id`='$peid'");
        $sl = 1;
        while ($fetch = mysqli_fetch_object($result)) {
            $emiRows .= "<tr>
                            <td>{$sl}</td>
                            <td>{$fetch->emi_dt}</td>
                            <td>{$fetch->emi_amt}</td>
                        </tr>";
            $sl++;
        }

        $extraDetails .= "
            <tr><td colspan='3'><b>EMI Details</b></td></tr>
            <tr><th>Sl No</th><th>EMI Date</th><th>Amount</th></tr>
            {$emiRows}
            <tr><td>Other</td><td>{$othrName}</td><td>{$fthpesla->othr_amt}</td></tr>
            <tr><td colspan='2'>Total</td><td>{$fthpesla->tot_amt}</td></tr>
        ";
    } else {
        // Cash or Others
        $extraDetails .= "
            <tr><td>Other</td><td>{$othrName}</td><td>{$fthpesla->othr_amt}</td></tr>
            <tr><td colspan='2'>Total</td><td>{$fthpesla->tot_amt}</td></tr>
        ";
    }
}
if ($fthpes->trnscto == "Bank Transfer") {
    // Fetch Bank Transfer entry
    $pechkqrbt = mysqli_query($con, "SELECT * FROM `fin_payment_entry_bank_trans` WHERE `payent_id`='{$fthpes->id}'");
    $fthpesbt = mysqli_fetch_object($pechkqrbt);

    // Organization
    $orgrow = mysqli_fetch_object(mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `id`='{$fthpesbt->org_nm}'"));

    // Bank account
    $bnkrow = mysqli_fetch_object(mysqli_query($con, "SELECT * FROM `fin_bankaccount` WHERE `id`='{$fthpesbt->bnkaccnt}'"));

    // Bank details
    $bnkaccrow = mysqli_fetch_object(mysqli_query($con, "SELECT * FROM `fin_bank` WHERE `id`='{$bnkrow->bnkname}'"));

    // Location
    $getloc = mysqli_fetch_object(mysqli_query($con, "SELECT * FROM `fin_location` WHERE `id`='{$bnkaccrow->location}'"));

    $tran_heading = 'Bank Transfer Details';

    $extraDetails = "
        <tr><td>Amount</td><td>{$fetchimps->transac_amt}</td></tr>
        <tr><td>Organization</td><td>{$orgrow->organisation}</td></tr>
        <tr><td>Bank Alias Name</td><td>{$bnkrow->accnm}</td></tr>
        <tr><td>Bank Account No.</td><td>{$bnkrow->accntnum}</td></tr>
        <tr><td>Branch</td><td>{$bnkaccrow->branch}</td></tr>
        <tr><td>Location</td><td>{$getloc->lname}</td></tr>
        <tr><td>IFSC Code</td><td>{$bnkaccrow->ifsc}</td></tr>
        <tr><td>CIF/CRN No</td><td>{$bnkaccrow->cifno}</td></tr>
        <tr><td>Remarks</td><td>{$fthpesbt->bnktrn_remarks}</td></tr>
    ";
}
if ($fthpes->trnscto == "Others") {
    // Fetch Others Entry
    $othrqr = mysqli_query($con, "SELECT * FROM `fin_payment_entry_others` WHERE `payent_id` = '{$fthpes->id}'");
    $fthothrs = mysqli_fetch_object($othrqr);

    // Fetch Head
    $detailsQry = mysqli_query($con, "SELECT * FROM fin_grouping_subtype WHERE id = '{$fthothrs->othrhd}'");
    $fthdDeQry = mysqli_fetch_object($detailsQry);

    // Fetch Project & Sub-Project
    $project_name = mysqli_fetch_object(mysqli_query($con, "SELECT pname FROM prj_project WHERE id = '{$fthothrs->prj_name}'"));
    $sbproject_name = mysqli_fetch_object(mysqli_query($con, "SELECT spname FROM prj_subproject WHERE id = '{$fthothrs->sprj_name}'"));

    // Determine Payment to Credit
    if (!empty($fthdDeQry->lnkwith) && $fthdDeQry->lnkwith != 'Indivisual') {
        $clmDeQry = mysqli_query($con, "SELECT {$fthdDeQry->col_nm} FROM {$fthdDeQry->lnkwith} WHERE id = '{$fthothrs->particlr}'");
        $fthclmDeQry = mysqli_fetch_object($clmDeQry);
        $pay_to_cre = !empty($fthclmDeQry->{$fthdDeQry->col_nm}) ? $fthclmDeQry->{$fthdDeQry->col_nm} : 'Not Available';
    } else {
        $pay_to_cre = 'Indivisual';
    }

    $tran_heading = "Others Payment Details";

    $extraDetails = "
        <tr><td>Head</td><td>" . (!empty($fthdDeQry->subtypenm) ? $fthdDeQry->subtypenm : 'Not Available') . "</td></tr>
        <tr><td>Project</td><td>" . (!empty($project_name->pname) ? $project_name->pname : 'Not Available') . "</td></tr>
        <tr><td>Sub-Project</td><td>" . (!empty($sbproject_name->spname) ? $sbproject_name->spname : 'Not Available') . "</td></tr>
        <tr><td>Payment to be Credit to</td><td>" . (!empty($pay_to_cre) ? $pay_to_cre : 'Not Available') . "</td></tr>
    ";

    if (!empty($fthothrs->other_charges_id)) {
        $otherReasonQry = mysqli_query($con, "SELECT * FROM fin_grouping_subtype WHERE id = '{$fthothrs->other_charges_id}'");
        $otherReason = mysqli_fetch_object($otherReasonQry);

        $extraDetails .= "
            <tr><td>Other Reason</td><td>" . (!empty($otherReason->subtypenm) ? $otherReason->subtypenm : 'Not Available') . "</td></tr>
            <tr><td>Other Charges</td><td>" . (!empty($fthothrs->other_charge_amt) ? number_format($fthothrs->other_charge_amt, 2) : '0.00') . "</td></tr>
        ";
    }

    $extraDetails .= "
        <tr><td>Request Amount</td><td>" . (!empty($fthothrs->othr_req_amt) ? number_format($fthothrs->othr_req_amt, 2) : '0.00') . "</td></tr>
        <tr><td>Total Amount</td><td>" . (!empty($fthothrs->paid_othr_amt) ? number_format($fthothrs->paid_othr_amt, 2) : '0.00') . "</td></tr>
    ";
}

if ($fthpes->trnscto == "Bill_Discounting") {
    // Fetch main entry
    $biidiscqry = mysqli_query($con, "SELECT * FROM fin_payment_entry_rxil WHERE `status` = '1' AND payent_id = '{$fthpes->id}'");
    $fetch = mysqli_fetch_object($biidiscqry);

    // Fetch related names
    $fthorgan = mysqli_fetch_object(mysqli_query($con, "SELECT id, organisation FROM prj_organisation WHERE id = '{$fetch->organ_id}'"));
    $fthfinancer = mysqli_fetch_object(mysqli_query($con, "SELECT id, companynm FROM prj_creditor WHERE id = '{$fetch->financer_id}'"));
    $fthproject = mysqli_fetch_object(mysqli_query($con, "SELECT id, pname FROM prj_project WHERE id = '{$fetch->prj_id}'"));
    $fthsubprj = mysqli_fetch_object(mysqli_query($con, "SELECT id, spname FROM prj_subproject WHERE id = '{$fetch->subprj_id}'"));
    $fthname = mysqli_fetch_object(mysqli_query($con, "SELECT id, fullname FROM mstr_emp WHERE id = '{$fetch->created_by}'"));

    $tran_heading = 'Bill Discounting';

    // Header info
    $extraDetails = "
        <tr><td>Financer Name</td><td>{$fthfinancer->companynm}</td></tr>
        <tr><td>Project Name</td><td>{$fthproject->pname}</td></tr>
        <tr><td>Sub Project Name</td><td>{$fthsubprj->spname}</td></tr>
        <tr><td>Created By / Final Approved By</td><td>{$fthname->fullname}</td></tr>
    ";

    // Fetch invoice details
    $invoiceRows = '';
    $sqlquery = mysqli_query($con, "SELECT * FROM fin_payment_entry_rxil_dtls WHERE payEntRxil_id = '{$fetch->id}' AND payent_id = '{$fthpes->id}'");
    $sl = 1;
    while ($ftch = mysqli_fetch_object($sqlquery)) {
        switch ($ftch->inv_type) {
            case 1:
                $invoice_type = 'Supplier';
                $invoice_name = mysqli_fetch_object(mysqli_query($con, "SELECT supplier_name FROM prj_supplier WHERE id = '{$ftch->inv_name}'"))->supplier_name;
                $invoice_no = mysqli_fetch_object(mysqli_query($con, "SELECT challan_no FROM fin_inv_proc_supplier WHERE id = '{$ftch->inv_no}'"))->challan_no;
                break;
            case 2:
                $invoice_type = 'Vendor';
                $invoice_name = mysqli_fetch_object(mysqli_query($con, "SELECT vendor_name FROM prj_vendor WHERE id = '{$ftch->inv_name}'"))->vendor_name;
                $invoice_no = mysqli_fetch_object(mysqli_query($con, "SELECT invno FROM fin_voucher WHERE id = '{$ftch->inv_no}'"))->invno;
                break;
            case 3:
                $invoice_type = 'Transporter';
                $invoice_name = mysqli_fetch_object(mysqli_query($con, "SELECT transport_name FROM prj_transport WHERE id = '{$ftch->inv_name}'"))->transport_name;
                $invoice_no = mysqli_fetch_object(mysqli_query($con, "SELECT invno FROM transport_entry WHERE id = '{$ftch->inv_no}'"))->invno;
                break;
        }
        $invoiceRows .= "
            <tr>
                <td>{$sl}</td>
                <td>{$invoice_type}</td>
                <td>{$invoice_name}</td>
                <td>{$invoice_no}</td>
                <td>{$ftch->amount}</td>
            </tr>
        ";
        $sl++;
    }

    // Other reason row
    $otherRow = '';
    if ($fetch->other_reason != '') {
        $dataothr = mysqli_fetch_object(mysqli_query($con, "SELECT DISTINCT subtypenm FROM fin_grouping_subtype WHERE id = '{$fetch->other_reason}'"));
        $otherRow = "
            <tr>
                <td colspan='2' align='right' style='color:blue;'>Other Reason:</td>
                <td colspan='2'>{$dataothr->subtypenm}</td>
                <td align='left' style='color:blue;'>" . number_format($fetch->other_charge, 2) . "</td>
            </tr>
        ";
    }

    // Total row
    $totalRow = "
        <tr>
            <td colspan='4' align='right' style='color:blue;'><b>Total :</b></td>
            <td align='left' style='color:blue;'><b>" . number_format($fetch->total_amount, 2) . "</b></td>
        </tr>
    ";
}
if ($fthpes->trnscto == "Arrear_Assignment") {
    $arrearqry = mysqli_query($con, "SELECT * FROM `fin_payment_entry_arrear` WHERE `payent_id`='$fthpes->id'");
    $ftcharr = mysqli_fetch_object($arrearqry);
    $tran_heading = 'Arrear Assignment Details';
    // Fetch Other Charges Subtype
    $sub_typ_nm = "Not Available";
    if (!empty($ftcharr->other_charges_id)) {
        $queryoth = mysqli_query(
            $con,
            "SELECT subtypenm 
             FROM fin_grouping_subtype 
             WHERE lnkwith = 'Individual' 
             AND id = '" . mysqli_real_escape_string($con, $ftcharr->other_charges_id) . "'"
        );
        if ($queryoth && mysqli_num_rows($queryoth) > 0) {
            $other = mysqli_fetch_object($queryoth);
            $sub_typ_nm = trim($other->subtypenm) !== '' ? trim($other->subtypenm) : "Not Available";
        }
    }

    $extraDetails = "
        <tr><td>Employee Name</td><td>{$ftcharr->emplyee_name}</td></tr>
        <tr><td>Employee Code</td><td>{$ftcharr->emp_code}</td></tr>
        <tr><td>Department</td><td>{$ftcharr->dept_nm}</td></tr>
        <tr><td>Pay Days</td><td>{$ftcharr->arr_apy_days}</td></tr>
        <tr><td>From Month</td><td>{$ftcharr->fromDate}</td></tr>
        <tr><td>To Month</td><td>{$ftcharr->toDate}</td></tr>
        <tr><td>Arrear CTC Pay</td><td>{$ftcharr->arr_ctc_pay}</td></tr>
        <tr><td>Arrear Net Pay</td><td>{$ftcharr->net_arr_pay}</td></tr>
        <tr><td>Other Charges</td><td>{$sub_typ_nm}</td></tr>
        <tr><td>Other Amount</td><td>{$ftcharr->other_charge_amt}</td></tr>
        <tr><td>Message</td><td>{$ftcharr->arrmessage}</td></tr>
    ";
}
// Start PDF
$mpdf = new mPDF('c', '', 10, 'Calibri', 15, 15, 16, 16, 9, 9, 'P');
ob_start();
?>

<style>
body { font-family: sans-serif; font-size: 10pt; }
table { border-collapse: collapse; width: 100%; margin-bottom: 12px; }
th, td { border: 1px solid #000; padding: 5px; }
th { background: #f0f0f0; }
.title { text-align: center; font-size: 14pt; font-weight: bold; margin-bottom: 10px; }
.section { background: #eee; font-weight: bold; }
</style>

<div class="title">PAYMENT OVERVIEW</div>

<table>
<tr class="section"><th colspan="2">Uploaded Payment Details</th></tr>
<tr><td>Request For</td><td><?= $fetchimps->trnscto ?></td></tr>
<tr><td>Request Number</td><td><?= $fetchimps->preqnum ?></td></tr>
<tr><td>Organisation</td><td><?= $fetchimps->organisation ?></td></tr>
<tr><td>Bank Account</td><td><?= $fetchimps->accnm ?></td></tr>
<tr><td>Uploaded By</td><td><?= $fetchimps->fullname ?></td></tr>
<tr><td>Upload Date</td><td><?= $fetchimps->upload_dt ?></td></tr>
<tr><td>Transaction Date</td><td><?= $fetchimps->transac_dt ?></td></tr>
<tr><td>Transaction Type</td><td><?= $fetchimps->transac_type ?></td></tr>
<tr><td>Transaction Amount</td><td><?= number_format($fetchimps->transac_amt, 2) ?></td></tr>
<tr><td>Payee Name</td><td><?= $fetchimps->payee_name ?></td></tr>
<tr><td>Description</td><td><?= $fetchimps->dscrptn ?></td></tr>
<tr><td>Reference</td><td><?= $fetchimps->reference ?></td></tr>
</table>

<?php if ($fthpes) { ?>
<table>
<tr class="section"><th colspan="2"><?= $tran_heading ?></th></tr>
<tr><td>Request Number</td><td><?= $fthpes->preqnum ?: 'Not Given' ?></td></tr>
<?= $extraDetails ?>
</table>
<?php } ?>

<table>
<tr class="section"><th colspan="2">Approval Details</th></tr>
<tr><td>Status</td><td style="color: <?= $color ?>"><?= $status ?></td></tr>
<tr><td>Status Details</td><td><?= $data ?></td></tr>
</table>

<?php
$html = ob_get_clean();
$html = mb_convert_encoding($html, 'UTF-8', 'UTF-8');
$mpdf->WriteHTML($html);
$filename = "PaymentOverview_{$fetchimps->bnkimpid}.pdf";
$mpdf->Output($filename, 'D');
exit;
?>
