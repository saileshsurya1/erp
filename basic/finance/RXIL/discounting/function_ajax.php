<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once('../../payment/VendorPayreq/getdetailsonamnt.php');

$action = isset($_REQUEST['action']) ? $_REQUEST['action'] : '';
$today  = date('Y-m-d');

//===========For Finacer 
if ($action == "Financer_Dtls") {
    $org_id = (int)$_POST['orgname'];

    // Start 
    $options = '<option value="">-- Select Financer --</option>';
    $financer_list = mysqli_query($con, "SELECT x.financer_id, y.id as sub_id, y.companynm, d.bank_id 
            FROM fin_rxil_financer x 
            INNER JOIN fin_rxil_financer_dtls d ON x.id = d.financer_id
            INNER JOIN prj_creditor y ON x.financer_id = y.id 
            WHERE x.status='1' AND x.orgnz_id ='$org_id' AND x.valid_dt <= '$today' AND x.valid_upto >= '$today' GROUP BY y.companynm");

    $has_financer = false; // Flag to track if any valid financer is found

    if ($financer_list && mysqli_num_rows($financer_list) > 0) {
        while ($row = mysqli_fetch_assoc($financer_list)) {
            $bank_id = intval($row['bank_id']);
            // Check for valid bank limit
            $limitqry = mysqli_query($con, "
                    SELECT 1 
                    FROM fin_rxil_bnk_limit 
                    WHERE bank_id = $bank_id 
                      AND orgnz_id = $org_id 
                      AND status = 1 
                      AND valid_dt <= '$today' 
                      AND valid_upto >= '$today' 
                    LIMIT 1
                ");

            if ($limitqry && mysqli_num_rows($limitqry) > 0) {
                $options .= '<option value="' . $row['sub_id'] . '">' . $row['companynm'] . '</option>';
                $has_financer = true;
            }
        }
    }
    if (!$has_financer) {
        $options = '<option value="">-- No Financers Available --</option>';
    }
    echo $options;
    exit;
}

//===========For Project
if ($action == "Project_Dtls") {
    $org_id = (int)$_POST['organnm'];

    //$orgqr = mysqli_query($con, "SELECT id, pname FROM `prj_project` WHERE status='1' AND ptype_org='$org_id'"); //AND (ptype='Corporate') Removed Sreedhar as per Request of Gayatri mam 13-10-2025
    $orgqr = mysqli_query($con, "SELECT id, pname FROM `prj_project` WHERE status='1'");

    if (mysqli_num_rows($orgqr) > 0) {
        $prj = "<option value=''>--- Select Project ---</option>";
        while ($getprj = mysqli_fetch_object($orgqr)) {
            $prj .= "<option value='" . $getprj->id . "'>" . $getprj->pname . "</option>";
        }
    } else {
        $prj = "<option value=''>No Project Found</option>";
    }

    echo $prj;
    exit;
}

//===========For Sub Project
if ($action == "SubProject_Dtls") {
    $prj_id = (int) $_POST['prj_id'];
    $sql = "SELECT id, spname FROM `prj_subproject` WHERE `status`='1' AND `pid`='$prj_id'";
    $res = mysqli_query($con, $sql);

    if (mysqli_num_rows($res) > 0) {
        echo '<option value="">--Select Sub Project--</option>';
        while ($row = mysqli_fetch_object($res)) {
            echo '<option value="' . $row->id . '">' . $row->spname . '</option>';
        }
    } else {
        echo '<option value="">No Sub Projects Found</option>';
    }
    exit;
}

//===========For Limit, Limit Used/Limit Assigned, Limit In Process, Limit 
if ($action == "finance_Calculation_data_Dtls") {
    $fincerId = (int)$_POST['fincerId'];
    $orgId    = mysqli_real_escape_string($con, $_POST['orgId']);
    $discId   = mysqli_real_escape_string($con, $_POST['discId']);

    $conditiondata = (!empty($discId)) ? " AND `id` != '$discId' " : "";

    $totalLimit        = 0.00;
    $totalLimit_used   = 0.00;
    $totalLimit_inprcs = 0.00;
    $today = date('Y-m-d');

    //-----get limit start-------
    $banks = [];
    // Corrected variable usage in SQL
    $sql = "SELECT d.bank_id FROM fin_rxil_financer_dtls d JOIN fin_rxil_financer a ON a.id = d.financer_id  WHERE a.financer_id ='$fincerId' AND a.orgnz_id ='$orgId' AND a.valid_dt <= '$today' AND a.valid_upto >= '$today' AND a.status = 1";

    $result = mysqli_query($con, $sql);
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $banks[] = $row;
        }
    }

    foreach ($banks as $bank) {
        $bank_id = intval($bank['bank_id']);

        $limitqry = mysqli_query($con, "SELECT limit_val FROM fin_rxil_bnk_limit WHERE bank_id ='$bank_id' AND orgnz_id ='$orgId' AND status ='1' AND valid_dt <= '$today' AND valid_upto >= '$today' ORDER BY id DESC LIMIT 1");

        if ($limitqry && mysqli_num_rows($limitqry) > 0) {
            $limitdata = mysqli_fetch_assoc($limitqry);
            $limit = floatval($limitdata['limit_val']);
        } else {
            $limit = 0.00;
        }

        $totalLimit += $limit;
    }
    $response['limit'] = number_format($totalLimit, 2, '.', '');
    //-----get limit end-------

    //-----get limit used start-------
    $paid_qry = mysqli_query($con, "SELECT SUM(y.amount) AS total_paid_amnt FROM `fin_payment_entry_rxil` y INNER JOIN `fin_payment_entry` p ON y.`payent_id`=p.`id` INNER JOIN `fin_rxil_discounting` x ON y.`req_no`=x.`discount_req_no` WHERE y.`organ_id`='$orgId' AND y.`financer_id`='$fincerId' AND x.`status` = '1' AND p.preqnum IS NOT NULL AND p.preqnum != '' AND p.pay_approval_stat IN ('2')");

    $ftch_paid_qry    = mysqli_fetch_object($paid_qry);
    $total_paid_amnt  = $ftch_paid_qry->total_paid_amnt;
    $totalLimit_used += (float)$total_paid_amnt;

    $response['limit_used'] = number_format($totalLimit_used, 2, '.', '');

    //-old---------
    /* $sql_check = mysqli_query($con, "SELECT `discount_req_no` FROM `fin_rxil_discounting` WHERE organ_id ='$orgId' AND finacer_id = '$fincerId' AND status = '1' ");
    
        if (mysqli_num_rows($sql_check) > 0) {
            $discount_numbers = [];
    
            while ($row = mysqli_fetch_object($sql_check)) {
                $discount_numbers[] = "'" . mysqli_real_escape_string($con, $row->discount_req_no) . "'";
            }
    
            $discount_list = implode(",", $discount_numbers);
    
            //Get total_amount from matching request numbers
            $qry = mysqli_query($con, "SELECT x.amount FROM `fin_payment_entry_rxil` x JOIN `fin_payment_entry` y ON x.payent_id = y.id WHERE y.preqnum IN ($discount_list) AND y.pay_approval_stat = '2' ");
    
            if ($qry) {
                while ($row = mysqli_fetch_object($qry)) {
                    $totalLimit_used += (float)$row->amount;
                }
                $response['limit_used'] = number_format($totalLimit_used, 2, '.', '');
            } else {
                $response['limit_used'] = '0.00';
            }
        } else {
            $response['limit_used'] = '0.00';
        } */

    //-----get limit used end-------

    //-----get limit inprocess start-------
    $sql_qry = mysqli_query($con, "SELECT SUM(x.request_amount) AS Tolat_inprcsAmount, p.pay_approval_stat FROM `fin_rxil_discounting` x LEFT JOIN `fin_payment_entry_rxil` y ON y.req_no = x.discount_req_no LEFT JOIN fin_payment_entry p ON y.payent_id = p.id WHERE x.organ_id = '$orgId' AND x.finacer_id = '$fincerId' AND x.status != '6' AND (p.pay_approval_stat IS NULL OR p.pay_approval_stat NOT IN ('2','3','6')) $conditiondata");

    $ftch_disAmount = mysqli_fetch_object($sql_qry);
    $Tolat_inprcsAmount = $ftch_disAmount->Tolat_inprcsAmount;
    $totalLimit_inprcs = $Tolat_inprcsAmount;
    $response['limit_process'] = number_format($totalLimit_inprcs, 2, '.', '');

    //--old query
    /*$sql_check1 = mysqli_query($con, "SELECT discount_req_no FROM `fin_rxil_discounting` WHERE `organ_id`='$orgId' AND `finacer_id` = '$fincerId' AND status!='6' ");
        
        if (mysqli_num_rows($sql_check1) > 0) {
            $discount_numbers = [];
    
            while ($row = mysqli_fetch_object($sql_check1)) {
                $discount_numbers[] = "'" . mysqli_real_escape_string($con, $row->discount_req_no) . "'";
            }
    
            $discount_list = implode(",", $discount_numbers);
    
            //Get total_amount from matching request numbers
            $qry = mysqli_query($con, "SELECT x.amount FROM fin_payment_entry_rxil x JOIN fin_payment_entry y ON x.payent_id = y.id WHERE y.pay_approval_stat NOT IN ('2','3') AND y.preqnum IN ($discount_list)");
    
            if ($qry) {
                while ($row = mysqli_fetch_object($qry)) {
                    $totalLimit_inprcs += $row->amount;
                }
                $response['limit_process'] = '₹' . number_format($totalLimit_inprcs, 2);
                
            } else {
                $response['limit_process'] = '0.00';
            }
        } else {
            $response['limit_process'] = '₹0.00';
        }*/
    //-----get limit inprocess end-------

    echo json_encode($response);
    exit;
}

//===========For Invoice Name details / Particular type id details
if ($action == "Particular_type_Dtls") {
    //echo "<pre>";print_r($_POST);exit;
    $inv_type   = intval($_POST['invoice_type']);
    $organ      = intval($_POST['organ']);
    $project    = intval($_POST['project']);
    $subproject = intval($_POST['subproject']);
    $query = '';

    if ($inv_type == '1') {
        // $query = "SELECT x.id AS xid, x.supplier_name AS name FROM prj_supplier x JOIN fin_inv_proc_supplier y ON x.id = y.suplr_id WHERE y.apv_status = 1 AND y.org_id = $organ GROUP BY name ORDER BY x.id DESC";
        $query = "SELECT z.id as MrnID,a.prj_id,a.sp_id,x.id AS xid,c.id as OrgId,c.organisation, x.supplier_name AS name FROM prj_mrn z ,prj_inventory y ,prj_supplier x ,prj_dispatch a ,prj_organisation c ,fin_inv_proc_supplier b WHERE z.suplr_name_id = x.id AND z.godwn_id = y.id AND z.inv_no = a.inv_no AND z.suplr_name_id = a.suplr_name_id AND z.ordr_dt = a.ordr_dte AND z.godwn_id = a.godwn_id AND a.org_name_id=c.id AND z.is_supplier_assign='1' AND z.is_cancel=0 AND z.mrn_status='3' AND a.status='1' AND z.status = '1' AND x.id = b.suplr_id AND a.org_name_id = '$organ' AND a.prj_id= '$project' AND a.sp_id= '$subproject' AND x.status = '1' GROUP BY x.id ORDER BY x.id DESC";
    } elseif ($inv_type == '2') {
        $query = "SELECT x.id AS xid, x.vendor_name AS name FROM prj_vendor x JOIN fin_voucher y ON x.id = y.vendornm JOIN fin_voucher_details z ON y.id = z.voucher_id WHERE y.org = '$organ' AND y.projnm= '$project' AND z.subproj= '$subproject' GROUP BY x.id ORDER BY x.id DESC";
    } elseif ($inv_type == '3') {
        $query = "SELECT x.id AS xid, x.transport_name AS name FROM prj_transport x JOIN transport_entry y ON x.id = y.transporter WHERE y.org = '$organ' AND y.project= '$project' AND y.subproj='$subproject' AND y.status=1 GROUP BY x.id ORDER BY x.id DESC";
    } else {
        echo '<option value="">Invalid Type</option>';
        exit;
    }

    $result = $con->query($query);

    if ($result && $result->num_rows > 0) {
        if ($inv_type == '1') {
            echo '<option value="">Select Supplier Name</option>';
        } else if ($inv_type == '2') {
            echo '<option value="">Select Vendor Name</option>';
        } else {
            echo '<option value="">Select Transporter Name</option>';
        }
        while ($row = $result->fetch_object()) {
            echo '<option value="' . htmlspecialchars($row->xid, ENT_QUOTES, 'UTF-8') . '">' . htmlspecialchars($row->name, ENT_QUOTES, 'UTF-8') . ' ( ' . htmlspecialchars($row->xid, ENT_QUOTES, 'UTF-8') . ' ) </option>';
        }
    } else {
        echo '<option value="">No Results Found</option>';
    }
}

//===========For Invoice Noumber according to invoice name details
if ($action == 'get_invoice_list_options') {
    $organisation = $_POST['organisation'];
    $project      = $_POST['project'];
    $subproject   = $_POST['subproject'];
    $inv_name     = $_POST['inv_name'];
    $invv_type    = $_POST['inv_type'];
    $query = '';

    if ($invv_type == 1) {
        //--old 
        //$query = "SELECT x.id AS xid,x.challan_no AS invno FROM fin_inv_proc_supplier x,prj_po_order y WHERE x.po_no = y.po_no AND y.org_id = '$organisation' AND y.prj_id= '$project' AND y.sp_id= '$subproject' AND x.suplr_id = '$inv_name' AND y.po_acceptance_status = '1' AND x.apv_status = '1' GROUP BY x.challan_no ORDER BY x.id DESC";
        //--New 
        $query = "SELECT x.id AS xid,x.challan_no AS invno,x.po_no,purpo.trade_amnt FROM `fin_inv_proc_supplier` x INNER JOIN `prj_po_order` y ON x.po_no = y.po_no INNER JOIN `pur_po_terms` purpo ON  y.`unique_id`= purpo.`unique_id` WHERE y.org_id = '$organisation' AND y.prj_id= '$project' AND y.sp_id= '$subproject' AND x.suplr_id = '$inv_name' AND y.po_acceptance_status = '1' AND x.apv_status = '1' AND purpo.trade_amnt <> 0 GROUP BY x.challan_no ORDER BY x.id DESC";
    } else if ($invv_type == 2) {
        //-new query
        // $query = "SELECT x.id AS xid,x.invno FROM fin_voucher x,fin_voucher_details y WHERE x.id=y.voucher_id AND x.vendornm='$inv_name' AND x.org='$organisation' AND x.status=1 AND x.projnm= '$project' AND y.subproj= '$subproject' AND x.invno IS NOT NULL GROUP BY x.invno";
        //- old query is correct # sreedhar  13-05-2026
        $query = "SELECT x.id AS xid,x.invno FROM fin_voucher x,fin_voucher_details y WHERE x.id=y.voucher_id AND x.vendornm='$inv_name' AND x.org='$organisation' AND x.status=1 AND x.projnm= '$project' AND y.subproj= '$subproject' AND x.invno IS NOT NULL GROUP BY x.id";
    } else if ($invv_type == 3) {
        //-new query
        $query = "SELECT x.id AS xid,x.invno FROM transport_entry x WHERE x.transporter='$inv_name' AND x.org='$organisation' AND x.project= '$project' AND x.subproj= '$subproject' AND x.status=1 AND x.invno IS NOT NULL GROUP BY x.invno";
        //- old query
        //$query = "SELECT x.id AS xid,x.invno FROM transport_entry x WHERE x.transporter='$inv_name' AND x.org='$organisation' AND x.project= '$project' AND x.subproj= '$subproject' AND x.status=1 AND x.invno IS NOT NULL GROUP BY x.id";
    }
    $result = $con->query($query);

    if ($result && $result->num_rows > 0) {
        if ($invv_type == '1') {
            echo '<option value="">Select Supplier Invoice</option>';
        } else if ($invv_type == '2') {
            echo '<option value="">Select Vendor Invoice</option>';
        } else {
            echo '<option value="">Select Transporter Invoice</option>';
        }
        while ($row = $result->fetch_object()) {
            if ($invv_type == 1) {
                $select_value = $display_value = $row->invno;
            } else if ($invv_type == 2) {
                $display_value = $row->invno;
                $select_value = $row->xid;
            } else if ($invv_type == 3) {
                $select_value = $display_value = $row->invno;
            }

            echo '<option value="' . htmlspecialchars($select_value, ENT_QUOTES, 'UTF-8') . '">' . htmlspecialchars($display_value, ENT_QUOTES, 'UTF-8') . '</option>';
        }
    } else {
        echo '<option value="">No Results Found</option>';
    }
}

//===========For a Single Row (AJAX) invoice number wise
if ($action == 'fetch_single_invoice_details') {
    $inv_type  = intval($_POST['inv_type']);
    $orgId     = intval($_POST['organisation']);
    $finnacer  = intval($_POST['financer']);
    $project   = intval($_POST['project']);
    $subproject = intval($_POST['subproject']);
    $inv_num   = $_POST['inv_num'];
    $patryclr_typId = intval($_POST['inv_name']);
    $discId = isset($_POST['discId']) ? intval($_POST['discId']) : '';
    $condition = !$discId ? "" : "AND x.discounting_id != '$discId'";

    $total_invc_amount   = 0.00;
    $totl_inprocessamount = 0.00;
    $totl_paidAmount     = 0.00;
    $totl_availableAmount = 0.00;
    $lc_inprocess_amnt   = 0.00;
    $lc_paidAmnt         = 0.00;

    //--Type wise 
    if ($inv_type == '1') { //supplier 

        $get_Dtls = mysqli_query($con, "SELECT `challan_no`,`id` AS invc_id,challan_dt FROM fin_inv_proc_supplier WHERE challan_no = '$inv_num' AND suplr_id='$patryclr_typId' AND org_id='$orgId' AND apv_status='1' ");
        $ftch_Dtls = mysqli_fetch_object($get_Dtls);
        $invc_id    = $ftch_Dtls->invc_id;
        $challan_dt = $ftch_Dtls->challan_dt;

        $get_invDtls = mysqli_query($con, "SELECT COALESCE(SUM(x.billed_tot), 0) AS invc_amount FROM `fin_inv_proc_supplier_tcs` x INNER JOIN `fin_inv_proc_supplier` y ON x.`sup_id`=y.`id` WHERE y.`challan_no` = '$inv_num' AND y.`suplr_id`='$patryclr_typId' AND y.`org_id`='$orgId' AND y.apv_status = '1'");
        if ($get_invDtls) {
            $ftch_invDtls = mysqli_fetch_object($get_invDtls);
            $total_invc_amount = (float)$ftch_invDtls->invc_amount;
        }

        /* $po_dtls = mysqli_query($con, "SELECT fips.challan_no,fips.po_no,ppo.id AS poid,ppo.unique_id,ppt.trade_amnt,ppt.po_amnt,fips.challan_dt,fips.id as invc_id FROM fin_inv_proc_supplier AS fips INNER JOIN prj_po_order AS ppo ON fips.po_no = ppo.po_no INNER JOIN pur_po_terms AS ppt ON ppo.unique_id = ppt.unique_id WHERE fips.id = '$inv_num' AND fips.org_id='$orgId' AND fips.suplr_id='$patryclr_typId' AND fips.apv_status='1' ");
                    
            $data = mysqli_fetch_object($po_dtls);
            $poid         = $data->poid;
            $po_no        = $data->po_no;
            $po_amnt      = $data->po_amnt;
            $po_trade_amnt= $data->trade_amnt;
            $challan_dt   = $data->challan_dt;
            $invc_id      = $data->invc_id;
            $challan_no   = $data->challan_no; 
            $response = [
                'inv_amount' => $total_invc_amount,
                'po_no'      => $po_no,
                'po_id'      => $poid,
                'po_amount'  => $po_amnt,
                'challan_no' => $challan_no,
                'challan_dt' => $challan_dt,
                'invc_id'    => $invc_id,
                'amount'     => $po_trade_amnt,
                'inprocess'  => $totl_inprocessamount,
                'paid'       => $totl_paidAmount,
                'availableamount'  => $totl_availableAmount
            ];*/

        //--Inprocess Amount
        $qryInProcess = mysqli_query($con, "SELECT SUM(x.amount) AS inprocessamount, y.id AS discounting_id, z.id AS dtls_payment_entryid, erx.id AS payment_entry_id, entr.id AS entry_id FROM `fin_rxil_discounting_details` x 
            INNER JOIN `fin_rxil_discounting` y ON x.discounting_id = y.id 
            LEFT JOIN `fin_payment_entry_rxil_dtls` z ON z.inv_no = x.invoice_no 
            LEFT JOIN `fin_payment_entry_rxil` erx ON erx.id = z.payEntRxil_id 
            LEFT JOIN `fin_payment_entry` entr ON entr.id = erx.payent_id AND entr.pay_approval_stat NOT IN ('2','3','6') 
            WHERE y.organ_id = '$orgId' AND y.invoice_type = '$inv_type' AND y.invoice_name = '$patryclr_typId' AND x.invoice_no = '$inv_num' AND x.status NOT IN (1,6) $condition");

        if ($qryInProcess) {
            $row = mysqli_fetch_object($qryInProcess);
            $totl_inprocessamount = (float)$row->inprocessamount;
        }

        //--Paid Amount
        $qryPaid = mysqli_query($con, "SELECT SUM(x.amount) AS paidAmount, y.id AS discounting_id, z.id AS dtls_payment_entryid, erx.id AS payment_entry_id, entr.id AS entry_id FROM `fin_rxil_discounting_details` x 
            INNER JOIN `fin_rxil_discounting` y ON x.discounting_id = y.id 
            INNER JOIN `fin_payment_entry_rxil_dtls` z ON x.invoice_no = z.inv_no 
            INNER JOIN `fin_payment_entry_rxil` AS erx ON z.payEntRxil_id = erx.id 
            INNER JOIN `fin_payment_entry` AS entr ON erx.payent_id = entr.id 
            WHERE y.organ_id = '$orgId' AND y.invoice_type = '$inv_type' AND y.invoice_name = '$patryclr_typId' AND x.invoice_no = '$inv_num' AND x.status = '1' AND entr.pay_approval_stat = '2' ");
        if ($qryPaid) {
            $row1 = mysqli_fetch_object($qryPaid);
            $totl_paidAmount = (float)$row1->paidAmount;
        }

        //LC inprocess amount invoice wise
        $lc_inprocess = mysqli_query($con, "SELECT SUM(a.reqamnt) AS lc_inprocess_amnt FROM fin_lc_discunt_invcdtls AS a INNER JOIN fin_lc_discunt AS b ON a.lc_discunt_id = b.id INNER JOIN fin_lcasgn_dtls AS c ON c.id = a.lcasgndtls_id WHERE b.`org_id`='$orgId' AND a.invoice_number = '$inv_num' AND b.suplr_id='$patryclr_typId' AND b.aproval_status != '6' AND c.aprv_status = '2' AND c.paid_status = '0'");
        if ($lc_inprocess) {
            $result_lc_inprocess = mysqli_fetch_object($lc_inprocess);
            $lc_inprocess_amnt = (float)$result_lc_inprocess->lc_inprocess_amnt;
        }


        //LC paid amount invoice wise
        $Paid_LC = mysqli_query($con, "SELECT SUM(a.reqamnt) AS lc_paidAmnt FROM fin_lc_discunt_invcdtls AS a INNER JOIN fin_lc_discunt AS b ON a.lc_discunt_id = b.id INNER JOIN fin_lcasgn_dtls AS c ON c.id = a.lcasgndtls_id WHERE b.`org_id`='$orgId' AND a.invoice_number = '$inv_num' AND b.suplr_id='$patryclr_typId' AND b.aproval_status NOT IN ('6','0','3','2','4') AND c.aprv_status = '2' AND c.paid_status = '1'");
        if ($Paid_LC) {
            $result_paid = mysqli_fetch_object($Paid_LC);
            $lc_paidAmnt = (float)$result_paid->lc_paidAmnt;
        }


        $totl_availableAmount = $total_invc_amount - ($totl_inprocessamount + $totl_paidAmount + $lc_inprocess_amnt + $lc_paidAmnt);

        $response = [
            'inv_amount' => $total_invc_amount,
            'invc_id'    => $invc_id,
            'challan_dt' => $challan_dt,
            'inprocess'  => $totl_inprocessamount,
            'paid'       => $totl_paidAmount,
            'lc_inprocess_amnt' => $lc_inprocess_amnt,
            'lc_paidAmnt'      => $lc_paidAmnt,
            'availableamount'  => $totl_availableAmount
        ];
        echo json_encode($response);
        exit;
    } else if ($inv_type == 3) {
        if ($inv_type == 3) {
            $get_invDtls = mysqli_query($con, "SELECT COALESCE(SUM(x.totalamnt), 0) AS invc_amount  FROM `transport_details` x INNER JOIN `transport_entry` y ON x.`trans_inv_id` =y.`id` WHERE y.`org`='$orgId' AND y.`invno` = '$inv_num' AND y.`transporter`='$patryclr_typId' AND y.`status`='1' ");
        }
        if ($get_invDtls) {
            $ftch_invDtls = mysqli_fetch_object($get_invDtls);
            $total_invc_amount = (float)$ftch_invDtls->invc_amount;
        }

        //--Inprocess Amount
        $qryInProcess = mysqli_query($con, "SELECT COALESCE(SUM(x.amount), 0) AS inprocessamount FROM fin_rxil_discounting_details x JOIN fin_rxil_discounting y WHERE x. discounting_id = y.id AND y.organ_id = '$orgId' AND x.invoice_no = '$inv_num' AND y.invoice_type = '$inv_type' AND y.invoice_name = '$patryclr_typId' AND y.status NOT IN ('1','6') $condition");

        if ($qryInProcess) {
            $row = mysqli_fetch_object($qryInProcess);
            $totl_inprocessamount = (float)$row->inprocessamount;
        }

        //--Paid Amount
        $qryPaid = mysqli_query($con, "SELECT COALESCE(SUM(x.amount), 0) AS paidAmount FROM fin_rxil_discounting_details x JOIN fin_rxil_discounting y WHERE x. discounting_id = y.id AND y.organ_id = '$orgId' AND x.invoice_no = '$inv_num' AND y.invoice_type = '$inv_type' AND y.invoice_name = '$patryclr_typId' AND y.status ='1' $condition");
        if ($qryPaid) {
            $row1 = mysqli_fetch_object($qryPaid);
            $totl_paidAmount = (float)$row1->paidAmount;
        }

        $totl_availableAmount = $total_invc_amount - ($totl_inprocessamount + $totl_paidAmount);

        $response = [
            'amount'     => $total_invc_amount,
            'inprocess'  => $totl_inprocessamount,
            'paid'       => $totl_paidAmount,
            'availableamount' => $totl_availableAmount
        ];
        echo json_encode($response);
        exit;
    } else if ($inv_type == 2) {
        $inv_numId = $inv_num; 
        $fetechsql = mysqli_query($con, "SELECT x.invno,x.id,x.vendornm,x.projnm,x.joborder,x.org, y.id, y.jon FROM `fin_voucher` x INNER JOIN prj_joborder_req y ON (x.joborder = y.id) WHERE x.id='$inv_numId'");
        if ($fetechsql) {
            $fetch = mysqli_fetch_object($fetechsql);
            $vendornmId = $fetch->vendornm;
            $projnmId = $fetch->projnm;
            $joborderNo = $fetch->jon;
            
            $invno = $fetch->invno;
        } else {
            $vendornmId = $patryclr_typId;
            $projnmId =  $project;
            $joborderNo = '';
            $invno = '';
        }

        // $get_invDtls = mysqli_query($con, "SELECT COALESCE(SUM(x.totl), 0) AS invc_amount FROM `fin_voucher_details` x INNER JOIN `fin_voucher` y ON x.`voucher_id`=y.`id` WHERE y.`invno` = '$inv_num' AND y.`vendornm`='$patryclr_typId' AND y.`org`='$orgId' AND y.`status`='1' ");

        $get_invDtls = mysqli_query($con, "SELECT COALESCE(SUM(x.totl), 0) AS invc_amount FROM `fin_voucher_details` x INNER JOIN `fin_voucher` y ON x.`voucher_id`=y.`id` WHERE y.`id` = '$inv_numId' AND y.`vendornm`='$patryclr_typId' AND y.`org`='$orgId' AND y.`status`='1' ");

        if ($get_invDtls) {
            $ftch_invDtls = mysqli_fetch_object($get_invDtls);
            $total_invc_amount = (float)$ftch_invDtls->invc_amount;
        }

        //--Inprocess Amount
        $qryInProcess = mysqli_query($con, "SELECT COALESCE(SUM(x.amount), 0) AS inprocessamount FROM fin_rxil_discounting_details x JOIN fin_rxil_discounting y WHERE x. discounting_id = y.id AND y.organ_id = '$orgId' AND x.invoice_no = '$invno' AND x.invNo_id = '$inv_numId' AND y.invoice_type = '$inv_type' AND y.invoice_name = '$patryclr_typId' AND y.status NOT IN ('1','6') $condition");

        if ($qryInProcess) {
            $row = mysqli_fetch_object($qryInProcess);
            $totl_inprocessamount = (float)$row->inprocessamount;
        }

        //--Paid Amount
        $qryPaid = mysqli_query($con, "SELECT COALESCE(SUM(x.amount), 0) AS paidAmount FROM fin_rxil_discounting_details x JOIN fin_rxil_discounting y WHERE x. discounting_id = y.id AND y.organ_id = '$orgId' AND x.invoice_no = '$invno' AND x.invNo_id = '$inv_numId' AND y.invoice_type = '$inv_type' AND y.invoice_name = '$patryclr_typId' AND y.status ='1' $condition");
        if ($qryPaid) {
            $row1 = mysqli_fetch_object($qryPaid);
            $totl_paidAmount = (float)$row1->paidAmount;
        }

        $totl_availableAmount = $total_invc_amount - ($totl_inprocessamount + $totl_paidAmount);

        // Job Order wise New work started by Sreedhar Hear




        $response = [
            'amount'     => $total_invc_amount,
            'inprocess'  => $totl_inprocessamount,
            'paid'       => $totl_paidAmount,
            'availableamount' => $totl_availableAmount,
            'joborderNo' => $joborderNo,
        ];
        echo json_encode($response);
        exit;
    }
}
