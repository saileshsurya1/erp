<?php
require_once('../auth.php');
require_once('../config.php');
include "dbFunctions.php";
$db = new Dbfunctions($con);
$empid = $_SESSION['ERP_SESS_ID'];
$getdateformatdetails = mysqli_query($con, "SELECT value FROM site_setting_tbl WHERE  code= 'df'");
$getdate = mysqli_fetch_assoc($getdateformatdetails);
$SiteDateFrmt = $getdate['value'];
$action = $_REQUEST['action'];


// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
 

$lnkwith = 'mstr_emp';
$Empsubtypes = $db->getSubtypeIds($lnkwith);
$array = explode(',', $Empsubtypes);
$array[] = 38;
$Empsubtypes2 = implode(',', $array);


function displayValueOrNA($value, $type = 'text', $format = null) {

    $value = trim((string)$value);

    if ($value === '' || $value === null ||  $value === '0000-00-00' ||  $value === '0000-00-00 00:00:00') {
        return '<span style="color:red;">Not Available</span>';
    }

    // Date handling
    if ($type === 'date') {

        $timestamp = strtotime($value);

        if ($timestamp === false || $timestamp <= 0) {
            return '<span style="color:red;">Not Available</span>';
        }

        if ($format) {
            return date($format, $timestamp);
        }
        return $value; 
    }
    return htmlspecialchars($value);
}



if ($action == "vendoptions") { //09-04-2025 #change Sree
    $custqry = mysqli_query($con, "SELECT   x.id AS vendorid, x.vendor_name, x.vendor_pan, IFNULL(y.sname, 'NA') AS state_name, x.vendor_status, x.status FROM prj_vendor x LEFT JOIN prj_state y ON x.bilstate = y.id WHERE  x.vendor_status='1'  ORDER BY x.vendor_name ASC ") or die(mysqli_error($con)); ?>

    <select name="custid" id="custid" class="form-control select2" onchange="userfilter()">
        <option value="">Select Vendor</option>
        <?php
        while ($custrec = mysqli_fetch_assoc($custqry)) {
            $id = $custrec['vendorid'];
            $vendor_name = ucwords(strtolower($custrec['vendor_name']));
            $vendor_pan = strtoupper($custrec['vendor_pan']);
            $state_name = ucwords(strtolower($custrec['state_name']));
            $status = $custrec['status'];

            if ($status == 1) {
                // $status_text = "<span style='color:blue;'>[Active/Verified]</span>";
                $status_text = "";
            } else {
                $status_text = "- <span style='color:red;'>[Inactive / Not Verified]</span>";
            }

            $display_text = "$vendor_name ($vendor_pan), $state_name$status_text";
            $sell = ($custid == $id) ? "selected" : "";
        ?>
            <option value="<?php echo $id; ?>" <?php echo $sell; ?>><?php echo $display_text; ?></option>
        <?php } ?>
    </select>
    <script type="text/javascript">
        $(document).ready(function() {
            $('#custid').select2({
                escapeMarkup: function(markup) {
                    return markup; // Allow HTML rendering
                }
            });
        });
    </script>

<?php
} else if ($action == "vendlist4ledger") {
    $orgns = $_REQUEST['orgns'];
    $custid = $_REQUEST['custid'] ?? '';
    $fmdate = $_REQUEST['fdts'];
    $fdts = date("Y-m-d", strtotime($fmdate));
    $todate = $_REQUEST['tdts'];
    $tdts = date("Y-m-d", strtotime($todate));

    if (isset($custid) && $custid != "") {
        $idstmt = "AND a.vendornm=$custid";
        $idstmt2 = "AND b.user_id=$custid";
        $idstmt3 = "AND a.expense_reasons_subgroup=$custid";
        $idstmt4 = "AND c.nm=$custid";
        $idstmt5 = "AND b.vndrnm=$custid";
        $idstmt6 = "AND b.particlr=$custid";
        $idstmt7 = "AND a.seltypname=$custid";
        $idstmt88 = " AND c.invoice_name = '$custid' ";
        $idstmt99 = " AND x.paymentLedgerTo_no = '$custid' ";
        $idstmt44 = " AND a.suplr_id = '$custid' ";
        $idstmt75 = " AND a.penalty_hldr_name = '$custid' ";
        $idstmt87 = " AND a.penalty_hldr_name = '$custid' ";
        $idstmt66 = " AND b.payment_creditor = '$custid' ";
        $idstmt15 = " AND b.clientnm = '$custid' "; 
    } else {
        $idstmt = "";
        $idstmt2 = "";
        $idstmt3 = "";
        $idstmt4 = "";
        $idstmt5 = "";
        $idstmt6 = "";
        $idstmt7 = "";
        $idstmt88 = "";
        $idstmt99 = "";
        $idstmt44 = "";
        $idstmt75 = "";
        $idstmt87 = "";
        $idstmt66 = "";
        $idstmt15 = "";
    }
    //$orgnname=$db->shownamefromidAlt("organisation","prj_organisation","id=$orgns");

    if ($orgns == 1000) {
        $orgnname = "All";
        $orgstmt = "";
        $orgstmt1 = "";
        $orgstmt2 = "";
        $orgstmt3 = "";
        $orgstmt4 = "";
        $orgstmt5 = "";
        $orgstmt6 = "";
        $orgstmt7 = "";
        $orgstmt8 = "";
        $orgstmt9 = "";
        $orgstmt88 = "";
        $orgstmt99 = "";
        $orgstmt75 = "";
        $orgstmt87 = "";
        $orgstmt66 = "";
        $orgstmt44 = "";
    } else {
        $orgstmt = "AND a.org=$orgns";
        $orgstmt1 = "AND a.org_id=$orgns";
        $orgstmt2 = "AND b.organisation=$orgns";
        $orgstmt3 = "AND b.org_id=$orgns";
        $orgstmt4 = "AND a.orgnsn=$orgns";
        $orgstmt5 = "AND a.orgnsn_name=$orgns";
        $orgstmt6 = "AND a.organisation=$orgns";
        $orgstmt7 = "AND c.organisation=$orgns";
        $orgstmt8 = "AND b.to_org_id=$orgns";
        $orgstmt9 = "AND a.orgn=$orgns";
        $orgstmt88 = " AND b.organ_id= '$orgns'";
        $orgstmt99 = " AND x.orgId= '$orgns'";
        $orgstmt75 = " AND a.organization_name= '$orgns'";
        $orgstmt87 = " AND a.organization_name= '$orgns'";
        $orgstmt66 = " AND b.org_id= '$orgns'";
        $orgstmt44 = " AND a.org_id= '$orgns'";
        $orgnname = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$orgns");
    }

    //==========details===============
    
    //  AND c.vendor_status = '1'  This is Vendor Approval Status i have Removed this as this one is report 
    $ledgrres = mysqli_query($con, "SELECT * FROM (
            (SELECT 2 AS usertype, 1 AS type, a.id, a.vendornm AS userid, c.vendor_name AS username, c.tin_no AS gstin, a.invno AS invoice_no, SUM(b.totl) AS cr, NULL AS dr, a.userdt AS createddate FROM fin_voucher a RIGHT JOIN fin_voucher_details b ON a.id = b.voucher_id LEFT JOIN prj_vendor c ON c.id = a.vendornm WHERE a.status = '1' $orgstmt $idstmt GROUP BY a.id )
              
			UNION ALL
            (SELECT 2 AS usertype,  2 AS type,  b.id,  b.user_id AS userid,  d.vendor_name AS username,  d.tin_no,  b.debit_note_no AS invoice_no,  NULL AS cr,  b.total_amt AS dr,  b.return_date AS createddate   FROM debit_notes b  RIGHT JOIN debit_note_items c ON b.id = c.debitnote_id  LEFT JOIN prj_vendor d ON d.id = b.user_id  WHERE b.user_type = 2  $orgstmt3 $idstmt2 AND b.status = 1  GROUP BY c.debitnote_id )
              
			UNION ALL
            (SELECT 2 AS usertype,  3 AS type,  b.id,  a.expense_reasons_subgroup AS userid,  c.vendor_name AS username,  c.tin_no,  b.ref_no AS invoice_no,  NULL AS cr,  a.amount AS dr,  a.exp_dt AS createddate  FROM exp_journal_expenditure a  LEFT JOIN exp_journal_entry b ON a.journal_id = b.id  LEFT JOIN prj_vendor c ON c.id = a.expense_reasons_subgroup  WHERE b.finl_aprvl = '1' AND a.expense_reasons = '2' $orgstmt2 $idstmt3 )
              
			UNION ALL
            ( SELECT 2 AS usertype, 4 AS type, a.id, a.vendornm AS userid, c.vendor_name AS username, c.tin_no, a.invno AS invoice_no, NULL AS cr, a.trspamnt AS dr, a.userdt AS createddate FROM fin_voucher a RIGHT JOIN fin_voucher_details b ON a.id = b.voucher_id LEFT JOIN fin_grouping_subtype d ON d.id = a.trs LEFT JOIN prj_vendor c ON c.id = a.vendornm WHERE a.status = '1' $orgstmt $idstmt AND a.is_tds = 1 GROUP BY a.id )
              
			UNION ALL
            (SELECT 2 AS usertype, 5 AS type, a.id, c.nm, d.vendor_name, d.tin_no, a.adj_no AS invoice_no, NULL AS cr, c.dbt AS dr, a.entry_date AS createddate FROM adjustment_entry a LEFT JOIN adjustment_entry_details c ON c.adj_id = a.id LEFT JOIN prj_vendor d ON c.nm = d.id WHERE a.status = 1 $orgstmt1 AND c.dc_typ = 1 AND d.vendor_status = '1' AND c.inv_typ = 2 $idstmt4 )
              
			UNION ALL
            (SELECT 2 AS usertype,  5 AS type,  a.id,  c.nm,  d.vendor_name,  d.tin_no,  a.adj_no AS invoice_no,  c.crdt AS cr,  NULL AS dr,  a.entry_date AS createddate  FROM adjustment_entry a LEFT JOIN adjustment_entry_details c ON c.adj_id = a.id LEFT JOIN prj_vendor d ON c.nm = d.id WHERE a.status = 1 $orgstmt1 AND c.dc_typ = 2 AND d.vendor_status = '1' AND c.inv_typ = 2 $idstmt4 )
              
			UNION ALL
            ( SELECT 2 AS usertype, 6 AS type, a.id, b.vndrnm AS userid, d.vendor_name AS username, d.tin_no, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_vendor b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id LEFT JOIN prj_vendor d ON d.id = b.vndrnm WHERE a.pay_approval_stat = '2' $orgstmt5 $idstmt5 AND a.trnsc_type = 'Credit' AND d.vendor_status = '1' )
              
            UNION ALL
            ( SELECT 2 AS usertype, 6 AS type, a.id, b.vndrnm AS userid, d.vendor_name AS username, d.tin_no, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_vendor b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id LEFT JOIN prj_vendor d ON d.id = b.vndrnm WHERE a.pay_approval_stat = '2' $orgstmt5 $idstmt5 AND a.trnsc_type = 'Debit' AND d.vendor_status = '1' )

			UNION ALL
            (SELECT 2 AS usertype, 6 AS type, a.id, b.clientnm AS userid,  d.vendor_name AS username, d.tin_no, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id LEFT JOIN prj_vendor d ON d.id = b.clientnm  WHERE a.pay_approval_stat = '2' AND d.vendor_status = '1' $orgstmt5 $idstmt15 AND a.trnsc_type = 'Credit' AND b.debtor_typ='2' )
    
            UNION ALL
            (SELECT 2 AS usertype, 6 AS type, a.id, b.clientnm AS userid, d.vendor_name AS username, d.tin_no, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id  LEFT JOIN prj_vendor d ON d.id = b.clientnm WHERE a.pay_approval_stat = '2' AND d.vendor_status = '1' $orgstmt5 $idstmt15 AND a.trnsc_type = 'Debit' AND b.debtor_typ='2' )


            UNION ALL
            ( SELECT 2 AS usertype, 6 AS type, a.id, b.particlr AS userid, d.vendor_name AS username, d.tin_no, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id LEFT JOIN prj_vendor d ON d.id = b.particlr WHERE a.pay_approval_stat = '2' $orgstmt5 $idstmt6 AND a.trnscto = 'Others' AND a.trnsc_type = 'Credit' AND b.othrhd = 2 AND d.vendor_status = '1' )
              
			UNION ALL
			( SELECT 2 AS usertype, 6 AS type, a.id, b.particlr AS userid, d.vendor_name AS username, d.tin_no, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id LEFT JOIN prj_vendor d ON d.id = b.particlr WHERE a.pay_approval_stat = '2' $orgstmt5 $idstmt6 AND a.trnscto = 'Others' AND a.trnsc_type = 'Debit' AND b.othrhd = 2 AND d.vendor_status = '1' )

            UNION ALL (SELECT 2 AS usertype, 40 AS type, a.id, a.suplr_id AS userid, d.vendor_name AS username, d.tin_no AS tin_no, a.lcd_uniqueId AS invoice_no, NULL AS cr, a.totl_amt_discunt AS dr, DATE_FORMAT(a.created_dt, '%Y-%m-%d') AS createddate  FROM `fin_lc_discunt` a  LEFT JOIN `prj_vendor` d ON a.`suplr_id` = d.`id`  WHERE a.aproval_status = '1'  AND a.partyType ='2' $idstmt44 $orgstmt44)

            UNION ALL (SELECT 2 AS usertype, 60 AS type, a.id, b.payment_creditor AS userid, d.vendor_name AS username, d.tin_no, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, DATE_FORMAT(c.transac_dt, '%Y-%m-%d') AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON (a.id = b.parent_id) INNER JOIN fin_banking_imports c ON (a.bnkimprt_id = c.id) LEFT JOIN prj_vendor d ON (d.id = b.payment_creditor) WHERE a.pay_approval_stat='2' AND d.vendor_status='1' AND a.trnscto='Patty_Cash' AND a.trnsc_type='Credit' AND b.head_id IN ('2') $orgstmt66 $idstmt66)

            UNION ALL (SELECT 2 AS usertype, 60 AS type, a.id, b.payment_creditor AS userid, d.vendor_name AS username, d.tin_no, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, DATE_FORMAT(c.transac_dt, '%Y-%m-%d') AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON (a.id = b.parent_id) INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN prj_vendor d ON (d.id = b.payment_creditor) WHERE a.pay_approval_stat='2' AND d.vendor_status='1' AND a.trnscto='Patty_Cash' AND a.trnsc_type='Debit' AND b.head_id IN ('2') $orgstmt66 $idstmt66)

        
            UNION ALL (SELECT 2 AS usertype, 80 AS type, a.id, c.invoice_name AS userid, d.vendor_name AS username, d.tin_no, b.discount_req_no as invoice_no, NULL AS cr, c.amount AS dr, DATE_FORMAT(a.created_on, '%Y-%m-%d') AS createddate FROM fin_rxil_bankerupdate a INNER JOIN fin_rxil_discounting b ON a.request_no = b.id INNER JOIN fin_rxil_discounting_details c ON b.id = c.discounting_id INNER JOIN prj_vendor d ON d.id = c.invoice_name WHERE a.status = '1' AND c.invoice_type='2' $orgstmt88 $idstmt88 )

            UNION ALL (SELECT 2 AS usertype, 90 AS type,x.id, x.paymentLedgerTo_no AS userid, d.vendor_name AS username,d.tin_no,x.reqNo AS invoice_no,NULL AS cr,x.reqAmount AS dr, DATE_FORMAT(x.createdDt, '%Y-%m-%d') AS createddate FROM `fin_direct_payments` x INNER JOIN prj_vendor d ON (x.paymentLedgerTo_no= d.id) WHERE x.paymentLdrHdId='2' AND x.status='1' AND x.paymentType_code IN ('4','5') $orgstmt99 $idstmt99 )
              
            UNION ALL
    	    (SELECT 2 AS usertype, 75 AS type, a.id, a.`penalty_hldr_name` AS userid, d.`vendor_name` AS username, d.`tin_no`, a.`request_no` AS invoice_no, NULL AS cr, a.total_pnlty_impse AS dr, DATE_FORMAT(a.created_on, '%Y-%m-%d') AS createddate FROM prj_penalty_dtls a INNER JOIN prj_vendor d ON (a.penalty_hldr_name = d.id) WHERE a.party_name='2' AND a.status='1' $orgstmt75 $idstmt75 )

		    UNION ALL
		    (SELECT 2 AS usertype, 87 AS type, f.`id`, a.`penalty_hldr_name` AS userid, d.`vendor_name` AS username, d.`tin_no`, f.`pnlty_rqst_no` AS invoice_no, f.wvoff_rqst_amnt AS cr, NULL AS dr, DATE_FORMAT(f.created_on, '%Y-%m-%d') AS createddate FROM prj_waveoff f INNER JOIN prj_penalty_dtls a ON f.pnlty_id = a.id AND a.party_name = '2' INNER JOIN prj_vendor d ON a.penalty_hldr_name = d.id WHERE f.status='1' $orgstmt87 $idstmt87 )

            UNION ALL
            (SELECT 2 AS usertype, 7 AS type, a.id, a.seltypname AS userid, d.vendor_name AS username, d.tin_no, 'Opening Balance' AS invoice_no, CASE WHEN a.amt_type = 'Credit' THEN ABS(a.opnbalamt) ELSE NULL END AS cr, CASE WHEN a.amt_type = 'Debit' THEN ABS(a.opnbalamt) ELSE NULL END AS dr, opnbal_date AS createddate FROM fin_opening_balance a LEFT JOIN prj_vendor d ON d.id = a.seltypname WHERE a.status = '1' $orgstmt4 $idstmt7 AND a.opnbalfor = 2 AND a.opnbal_date >= '$fdts' AND d.vendor_status = '1' )
           ) results
        ORDER BY createddate ASC");
     
    $credcnt = mysqli_num_rows($ledgrres);
    $finreport = array();
    while ($ledgrrec = mysqli_fetch_assoc($ledgrres)) {
        $usertype = $ledgrrec['usertype'];
        $username = ucwords(strtolower(trim($ledgrrec['username'])));
        if ($username != "") $finreport[$username][$usertype][] = $ledgrrec;
    }


    ?>
    <div class="panel-body" id="custlist4ledgerdiv" style="padding: 5px;max-height:420px;overflow:auto;">
        <form id="cfr_frm" method="POST">
            <input type="hidden" id="from_date" name="from_date" value="<?= $fdts ?>">
            <input type="hidden" id="to_date" name="to_date" value="<?= $tdts ?>">
            <input type="hidden" id="orgns" name="orgns" value="<?= $orgns ?>">
            <input type="hidden" id="cust_id" name="cust_id">
        </form>

        <form method="POST" id="excelpdfrm2">
            <input type="hidden" name="action" value="userledgstmt">
            <input type="hidden" id="us_type" name="us_type" value="<?= $usertype ?>">
            <input type="hidden" id="organisation_id2" name="organisation_id" value="">
            <input type="hidden" id="frm_date2" name="frm_date" value="">
            <input type="hidden" id="t_date2" name="t_date" value="">
            <input type="hidden" id="c_id2" name="c_id" value="">
        </form>

        <table class="table table-hover table-bordered" id="mdfr" width="100%">
            <thead>
                <tr>
                    <td colspan="4" align="center">
                        <strong>Period : </strong><?= $fmdate ?> to <?= $todate ?>
                    </td>
                    <td colspan="4" align="center">
                        <strong>Organisation : </strong><?= $orgnname ?>
                    </td>
                </tr>
                <tr class="info">
                    <th style="text-align: center !important;">S/N</th>
                    <th style="text-align: center !important;">Name</th>
                    <th style="text-align: center !important;">Head</th>
                    <th style="text-align: center !important;">GSTIN</th>
                    <th style="text-align: center !important;">PAN</th>
                    <th style="text-align: right;">Opening Balance</th>
                    <th style="text-align: right;">Total Debit</th>
                    <th style="text-align: right;">Total Credit</th>
                    <th style="text-align: right;">Closing Balance</th>
                </tr>
            </thead>
            <tbody>
                <?php
                //=========common report==========
                $sl = 0;
                $all_obamnt = 0;
                $all_dramnt = 0;
                $all_cramnt = 0;
                $all_cbamnt = 0;
                foreach ($finreport as $usrnm => $usrnmdtl) {

                    foreach ($usrnmdtl as $usrtyp => $usrdtl) {

                        $usrid = $usrdtl[0]['userid'];
                        if ($usrtyp == 2) {
                            $utype = $usrtyp;
                            $hdname = "Vendor";
                        }

                        $sl++;
                        $tot_cr = 0;
                        $tot_db = 0;
                        if ($orgns == 1000) {
                            $opnbalamt = $db->shownamefromidAlt("opnbalamt", "fin_opening_balance", "seltypname=$usrid AND opnbalfor=$utype AND opnbal_date<'$fdts'");
                        } else {
                            $opnbalamt = $db->shownamefromidAlt("opnbalamt", "fin_opening_balance", "seltypname=$usrid AND opnbalfor=$utype AND orgnsn=$orgns AND opnbal_date<'$fdts'");
                        }
                        if ($opnbalamt == "") $opnbalamt = 0;
                        $opening_balamnt = $opnbalamt;
         
                        foreach ($usrdtl as $usrrec) {

                            //==========conditions============
                            $ledg = $usrrec;
                            $adjid = $ledg['id'];
                            $gstin = $ledg['gstin'];

                            if ($ledg['type'] == 5) {
                                if ($ledg['dr'] != NULL) {
                                    $dbcnt = $db->shownamefromidAlt("count(id)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=1");
                                    if ($dbcnt > 1) {
                                        $ledg['dr'] = $db->shownamefromidAlt("dbt", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=1 AND inv_typ=$utype AND nm=$usrid");
                                    }
                                } else if ($ledg['cr'] != NULL) {
                                    $cdcnt = $db->shownamefromidAlt("count(id)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=2");
                                    if ($cdcnt > 1) {
                                        $ledg['cr'] = $db->shownamefromidAlt("crdt", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=2 AND inv_typ=$utype AND nm=$usrid");
                                    }
                                }
                            }

                            $dr = $ledg['dr'];
                            $cr = $ledg['cr'];

                            //=============from to date specific============
                            if (strtotime($ledg['createddate']) >= strtotime($fdts) && strtotime($ledg['createddate']) <= strtotime($tdts)) {
                                $tot_db += $dr;
                                $tot_cr += $cr;
                            } else if (strtotime($ledg['createddate']) < strtotime($fdts)) {
                                // echo $ledg['createddate'] . ' <' . $fdts . "Type " . $ledg['type'] . ' Amount - ' . $dr ; echo "<hr>"; // Debug purpose
                                $ledg['bal'] = $opening_balamnt + $cr - $dr;
                                $opening_balamnt = $ledg['bal'];
                            }
                            //=============from to date specific============
                            unset($ledg);
                            //==========conditions============
                        }

                        $closing_balance = $opening_balamnt + $tot_cr - $tot_db;

                        $finsummary[$usrtyp][$usrid]['username'] = $usrnm;
                        $finsummary[$usrtyp][$usrid]['gstin'] = $gstin;
                        $all_obamnt += $finsummary[$usrtyp][$usrid]['ob'] = $opening_balamnt;
                        $all_dramnt += $finsummary[$usrtyp][$usrid]['dr'] = $tot_db;
                        $all_cramnt += $finsummary[$usrtyp][$usrid]['cr'] = $tot_cr;
                        $all_cbamnt += $finsummary[$usrtyp][$usrid]['cb'] = $closing_balance;
                        //$finsummary[$usrtyp][$usrid]['createddate']=$createddate;
                        $opening_balamnt = number_format((float)$opening_balamnt, 2, '.', '');
                        $tot_db = number_format((float)$tot_db, 2, '.', '');
                        $tot_cr = number_format((float)$tot_cr, 2, '.', '');
                        $closing_balance = number_format((float)$closing_balance, 2, '.', '');

                        // 09-04-2025 #Change Sreedhar
                        $custqry = mysqli_query($con, "SELECT   x.id AS vendorid, x.vendor_name, x.vendor_pan, x.pan_attach, IFNULL(y.sname, 'NA') AS state_name, x.vendor_status FROM prj_vendor x   LEFT JOIN prj_state y ON x.bilstate = y.id WHERE x.id='$usrid'  ORDER BY x.vendor_name ASC ") or die(mysqli_error($con));
                        while ($custrec = mysqli_fetch_assoc($custqry)) {
                            $id = $custrec['vendorid'];
                            $vendor_name = ucwords(strtolower($custrec['vendor_name']));
                            $vendor_pan = strtoupper($custrec['vendor_pan']);
                            $state_name = ucwords(strtolower($custrec['state_name']));
                            $status = $custrec['vendor_status'];
                            $pan_attach = $custrec['pan_attach'];
                            if (empty($vendor_pan)) $vendor_pan = 'Not Available';
                            if ($status == 1) {
                                // $status_text = "<span style='color:blue;'>[Active/Verified]</span>";
                                $status_text = "";
                            } else {
                                $status_text = " -<span style='color:red;'>[Inactive / Not Verified]</span>";
                            }
                            $usrnmWithDtls = "$vendor_name ($vendor_pan), $state_name $status_text";
                        } ?>
                        <tr>
                            <td><?php echo $sl; ?></td>
                            <?php if ($usrtyp == 2) { ?>
                                <td><a onclick="showvendorledger(<?php echo $usrid; ?>)" style="text-decoration: none;cursor: pointer;" data-toggle="modal" data-target="#myModal"><?php echo $usrnmWithDtls; ?></a></td>
                            <?php } ?>
                            <td><?= $hdname ?></td>
                            <td><?= $gstin ?></td>
                            <td align='center'>
                                <?php if (!empty($pan_attach)) { ?>
                                    <a href="fileDownloader.php?action=PanDownload&file=<?php echo urlencode($pan_attach); ?>&pan=<?php echo urlencode($vendor_pan); ?>&loc=1" target="_blank">
                                        <i class="fa-solid fa-download"></i> <?php echo $vendor_pan; ?>
                                    </a>
                                <?php } else {
                                    echo '<p style="color:red">'.$vendor_pan.'</p>';
                                } ?>
                            </td>
                            <td align="right">&#8377;<?= $opening_balamnt ?></td>
                            <td align="right">&#8377;<?= $tot_db ?></td>
                            <td align="right">&#8377;<?= $tot_cr ?></td>
                            <td align="right">&#8377;<?= $closing_balance ?></td>
                        </tr>
                    <?php
                    }
                }
                if ($credcnt > 0) {
                    $all_obamnt = number_format((float)$all_obamnt, 2, '.', '');
                    $all_dramnt = number_format((float)$all_dramnt, 2, '.', '');
                    $all_cramnt = number_format((float)$all_cramnt, 2, '.', '');
                    $all_cbamnt = number_format((float)$all_cbamnt, 2, '.', '');
                    ?>
                    <tr>
                        <td colspan="5" align="right"><strong>TOTAL</strong></td>
                        <td align="right">&#8377;<strong><?= $all_obamnt ?></strong></td>
                        <td align="right">&#8377;<strong><?= $all_dramnt ?></strong></td>
                        <td align="right">&#8377;<strong><?= $all_cramnt ?></strong></td>
                        <td align="right">&#8377;<strong><?= $all_cbamnt ?></strong></td>
                    </tr>
                <?php
                }
                //exit();
                //=========common report==========
                ?>
            </tbody>
        </table>
    </div>
<?php
} else if ($action == "showvendorledgerstmt") {
    $from_date = $_POST['from_date'];
    $to_date = $_POST['to_date'];
    $orgns = $_POST['orgns'];
    $cust_id = $_POST['cust_id'];

    $fmfd = date("d-m-Y", strtotime($from_date));
    $fmtd = date("d-m-Y", strtotime($to_date));

    $en_ledgdtls = $db->getVendorLedgerstatement($from_date, $to_date, $orgns, $cust_id);
    $ledgdtls = json_decode($en_ledgdtls, true);
    //echo"<pre>";print_r($ledgdtls);echo"</pre>";
    $fromdate = $ledgdtls['fromdate'];
    $todate = $ledgdtls['todate'];
    $organisation = $ledgdtls['organisation'];
    $companynm = $ledgdtls['companynm'];
    $ob = $ledgdtls['ob'];

    // 09-04-2025 #Change Sreedhar
    $custqry = mysqli_query($con, "SELECT   x.id AS vendorid, x.vendor_name, x.vendor_pan, IFNULL(y.sname, 'NA') AS state_name, x.vendor_status FROM prj_vendor x   LEFT JOIN prj_state y ON x.bilstate = y.id WHERE x.id='$cust_id'  ORDER BY x.vendor_name ASC ") or die(mysqli_error($con));
    while ($custrec = mysqli_fetch_assoc($custqry)) {
        $id = $custrec['vendorid'];
        $vendor_name = ucwords(strtolower($custrec['vendor_name']));
        $vendor_pan = strtoupper($custrec['vendor_pan']);
        $state_name = ucwords(strtolower($custrec['state_name']));
        $status = $custrec['vendor_status'];
        if ($status == 1) {
            // $status_text = "<span style='color:blue;'>[Active/Verified]</span>";
            $status_text = "";
        } else {
            $status_text = " -<span style='color:red;'>[Inactive / Not Verified]</span>";
        }
        $usrnmWithDtls = "$vendor_name ($vendor_pan), $state_name$status_text";
    }

    if (isset($ledgdtls['filter_ledg_array'])) {
        $filter_ledg_array = $ledgdtls['filter_ledg_array'];
    }
    //==============use function=========
    ?>

    <div class="panel panel-info" style="margin-top: 10px;margin-bottom: 0px;">
        <div class="panel-heading">
            <div class="row">

                <div class="col-md-9">
                    <strong><?= ucwords(strtolower($companynm)) ?> LEDGER</strong>
                </div>
                <div class="col-md-1" align="right">
                    <button type="submit" class="btn btn-primary" style="font-weight:600" onclick="excelpdf2(1)">PDF</button>
                </div>
                <div class="col-md-1" align="right">
                    <button type="submit" class="btn btn-warning" style="font-weight:600" onclick="excelpdf2(2)">Excel</button>
                </div>

                <div class="col-md-1" align="right">
                    <button onclick="printlist('showledgerstmtdiv','Vendor Ledger Statement')" class="btn btn-primary" style="font-weight:600">Print</button>
                </div>
            </div>
        </div>
        <div class="panel-body " id="showledgerstmtdiv">
            </script>
            <div class="table-responsive">
                <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
                    <thead>
                        <tr class="warning">
                            <td colspan="5">
                                <strong>Vendor Name : </strong><?php echo $usrnmWithDtls; ?><br>
                                <strong>Organisation : </strong><?php echo $organisation; ?>
                            </td>
                            <td colspan="5">
                                <strong>Period : </strong><?php echo $fromdate; ?> to <?php echo $todate; ?><br>
                                <?php if (isset($ob)) { ?><strong>Opening Balance : </strong>&#8377;<?php echo $ob; ?><?php } ?>
                            </td>
                        </tr>
                        <tr class="info">
                            <th style="text-align: center;">S/N</th>
                            <th style="text-align: center;">Type</th>
                            <th style="text-align: center;">Date</th>
                            <th style="text-align: center;">Reference</th>
                            <th style="text-align: center;" title="Only for Payments">Pay. Request No. </th>
                            <th style="text-align: center;" title="Job order Number">JO Number</th>
                            <th style="text-align: center;">Particulars</th>
                            <th style="text-align: right;">Dr.</th>
                            <th style="text-align: right;">Cr.</th>
                            <th style="text-align: right;">Balance</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                         $filter_ledg_array = $filter_ledg_array ?? [];
                        if (count($filter_ledg_array) > 0) {
                            $sl = 0;
                            $all_dr = 0;
                            $all_cr = 0;
                            $all_bal = 0;

                            //echo"<pre>";print_r($filter_ledg_array);echo"</pre>";
                            foreach ($filter_ledg_array as $key => $custrec) {

                                $type = $custrec['type'];
                                $id = $custrec['id'];
                                $invoice_no = $custrec['invoice_no'];
                                $JobOrderNo = $custrec['JoId'];
                                // $JoId = $custrec['JoId'];

                                if ($custrec['PmtReqNo'] != '') {
                                    $PmtReqNo = $custrec['PmtReqNo'];
                                } else {
                                    $PmtReqNo = '<font color="red">Not Available</font>';
                                }

                                if ($JobOrderNo != '000') {
                                    if ($JobOrderNo != '' && $JobOrderNo != 00) {
                                        if ($type == 1 || $type == 4) {
                                            $JobOrderNo = $db->shownamefromidAlt('jon', 'prj_joborder_req', "id='$JobOrderNo'");
                                        } else {
                                            $JobOrderNo = $JobOrderNo;
                                        }
                                        $JobOrderNo = 'JO - ' . $JobOrderNo;
                                    } else {
                                        $JobOrderNo = '<font color="red">Not Available</font>';
                                    }
                                } else if ($JobOrderNo == '000') {
                                    $JobOrderNo = 'Not Used'; // This for when Jo number is not used in that section.
                                }

                                if ($type == 1) {
                                    $ttypename = "Bill";
                                    $particular_name = $invoice_no;
                                    $reference = '';
                                } else if ($type == 2) {
                                    $reference = $custrec['particular_name'];
                                    $dn_type = $custrec['invtype'];
                                    if ($dn_type == 1) $dbtpe = "Quantity Return";
                                    else if ($dn_type == 2) $dbtpe = "Rate difference";
                                    else if ($dn_type == 3) $dbtpe = "Cash Discount";
                                    $ttypename = "Debit Note (" . $dbtpe . ")";
                                    $particular_name = $invoice_no;
                                } else if ($type == 4) {
                                    $ttypename = "Bill Tds";
                                    $particular_name = $custrec['particulars'];
                                    $reference = $invoice_no;
                                } else if ($type == 6) {
                                    $ttypename = "Bank Payment";
                                    $particular_name = $custrec['particular_name'];
                                    $reference = $invoice_no;
                                } else if ($type == 5) {
                                    $ttypename = "Adj. Entry";
                                    $particular_name = $custrec['particular_name'];
                                    $reference = $invoice_no;
                                } else if ($type == 3) {
                                    $ttypename = "Expense";
                                    $particular_name = $custrec['particular_name'];
                                    $reference = $invoice_no;
                                } else if ($type == 80) {
                                    $ttypename = "Bill Discounting";
                                    $particular_name = $custrec['particular_name'];
                                    $reference = $invoice_no;
                                } else if ($type == 90) {
                                    $ttypename = $custrec['invtype'];
                                    $particular_name = $custrec['particular_name'];
                                    $reference = $invoice_no;
                                }else if($type==40){
                                    $reference=$invoice_no;
                                    $ttypename = "LC Discounting";
                                    $particular_name= $custrec['particular_name'];
				    		    } else if ($type == 60) {
                                    $ttypename = "Bank Payment (Petty Cash)";
                                    $particular_name = $custrec['particular_name'];
                                    $reference = $invoice_no;
                                } else if ($type == 75) {
                                    $ttypename = "Penalty";
                                    $particular_name = $custrec['particular_name'];
                                    $reference = $invoice_no;
                                } else if ($type == 87) {
                                    $ttypename = "Waveoff";
                                    $particular_name = $custrec['particular_name'];
                                    $reference = $invoice_no;
                                } else {
                                    $particular_name = $invoice_no;
                                    $reference = '';
                                }

                                $all_dr += $dr = $custrec['dr'];
                                if ($dr == "") $dr = '0.00';
                                $all_cr += $cr = $custrec['cr'];
                                if ($cr == "") $cr = '0.00';
                                $all_bal += $bal = $custrec['bal'];
                                $dr = number_format((float)$dr, 2, '.', '');
                                $cr = number_format((float)$cr, 2, '.', '');
                                $bal = number_format((float)$bal, 2, '.', '');
                                $createddate = $custrec['createddate'];
                                $createddate = date("d-m-Y", strtotime($createddate));
                                $sl++;
                                if ($type == 7) { ?>
                                    <tr>
                                    <?php } else { ?>
                                    <tr onclick="showVendInvDtls(<?php echo  $type; ?>,<?php echo  $id; ?>,2,<?php echo  $dn_type; ?>)" style="cursor: pointer;" data-toggle="modal" data-target="#myModal2">
                                    <?php } ?>
                                    <td align="center"><?php echo  $sl; ?></td>
                                    <td align="center"><?php echo  $ttypename; ?></td>
                                    <td align="center"><?php echo  $createddate; ?></td>
                                    <td align="center"><?php echo  $reference; ?></td>
                                    <td align="center"><?php if ($type == 6) {
                                                            echo $PmtReqNo;
                                                        } else {
                                                            echo '----';
                                                        } ?> </td>
                                    <td align="center"><?php echo  $JobOrderNo; ?></td>
                                    <td align="center"><?php echo  $particular_name; ?></td>
                                    <td align="right">&#8377;<?php echo  $dr; ?></td>
                                    <td align="right">&#8377;<?php echo  $cr; ?></td>
                                    <td align="right">&#8377;<?php echo  $bal; ?></td>
                                    </tr>
                                <?php

                            }
                            $all_dr = number_format((float)$all_dr, 2, '.', '');
                            $all_cr = number_format((float)$all_cr, 2, '.', '');
                            $all_bal = number_format((float)$all_bal, 2, '.', '');
                                ?>
                                <tr>
                                    <td colspan="7" align="right"><strong>Total</strong></td>
                                    <td align="right">&#8377;<strong><?php echo $all_dr; ?></strong></td>
                                    <td align="right">&#8377;<strong><?php echo $all_cr; ?></strong></td>
                                    <!-- <td align="right">&#8377;<strong><?php echo $all_bal; ?></strong></td> -->
                                    <td align="right">&#8377;<strong><?php echo $bal; ?></strong></td>
                                </tr>
                            <?php } else { ?>
                                <tr>
                                    <td colspan="7" align="center"><strong style="color:red;">! No Transactions</strong></td>
                                    <td align="right">&#8377;0.00</td>
                                    <td align="right">&#8377;0.00</td>
                                    <td align="right">&#8377;<?php echo $ob; ?></td>
                                </tr>
                            <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script type="text/javascript">
        function excelpdf2(optn) {
            if (optn == 1) {
                $("#excelpdfrm2").attr('action', 'pdfdownload2.php');
                $("#excelpdfrm2").submit();
            } else if (optn == 2) {
                $("#excelpdfrm2").attr('action', 'excelexport.php');
                $("#excelpdfrm2").submit();
            }
        }
    </script>
<?php
} else if ($action == "vendInvDtls") {
    $dispatchid = $_REQUEST['invid'];
    $usrtype = $_REQUEST['usrtype'];
    if ($usrtype == 1) $user_type_name = "Supplier";
    else if ($usrtype == 2) $user_type_name = "Vendor";
    else if ($usrtype == 3) $user_type_name = "Transporter";
    else if ($usrtype == 4) $user_type_name = "Employee";
    else if ($usrtype == 11) $user_type_name = "Customer";

    if ($usrtype == 2) { //Vendor
        $disquery = $db->getRecordsfromDatabase("vendornm AS user_id,billstate,org,invno,userdt AS inv_date,cdt AS entry_date,status,empcode AS created_by,is_tds,trs,tprs,trspamnt", "fin_voucher", "id=$dispatchid", "", "");
        $disitmqry = $db->getRecordsfromDatabase("a.qty,a.rt,a.igst,a.cgst,a.sgst,a.amnt AS taxable_amt,a.igstamnt,a.cgstamnt,a.sgstamnt,a.totl AS tot_amt,b.spname AS mat_name", "fin_voucher_details a LEFT JOIN prj_subproject b ON a.subproj=b.id", "a.voucher_id=$dispatchid", "a.id DESC", "");
    } else if ($usrtype == 3) { //transporte AS mat_idr
        $disquery = $db->getRecordsfromDatabase("transporter AS user_id,billstate,org,invno,userdate AS inv_date,cdat AS entry_date,status,empcode AS created_by,project,subproj,descpp,descp_commr,descp_fin", "transport_entry", "id=$dispatchid", "", "");
        $disitmqry = $db->getRecordsfromDatabase("a.hsn,a.qty,a.rt,a.igst,a.cgst,a.sgst,a.amnt AS taxable_amt,a.igstamnt,a.cgstamnt,a.sgstamnt,a.totalamnt AS tot_amt,b.subtypenm AS mat_name", "transport_details a LEFT JOIN fin_grouping_subtype b ON a.transportig_charg=b.id", "a.trans_inv_id=$dispatchid", "a.id DESC", "");
    }

    $disitemcnt = $disitmqry->num_rows;
    if ($disitemcnt > 0) {
        while ($disrec = $disquery->fetch_assoc()) {
            $user_id = $disrec['user_id'];
            $billstate = $disrec['billstate'];
            $org_id = $disrec['org'];
            $invoice_no = $disrec['invno'];
            $invoice_date = $disrec['inv_date'];
            $cdt = $disrec['entry_date'];
            $format_entry_date = date("d M Y", strtotime($cdt));
            $format_invoice_date = date("d M Y", strtotime($invoice_date));
            $status = $disrec['status']; //3:Final Approved
            $created_by = $disrec['created_by'];

            if ($usrtype == 2) {
                if ($status == 1) {
                    $stname = "Approved";
                    $ststyle = "success";
                } else if ($status == 2) {
                    $stname = "! Pending";
                    $ststyle = "warning";
                } else if ($status == 3) {
                    $stname = "! Cancelled";
                    $ststyle = "danger";
                }
            } else {
                if ($status == 1) {
                    $stname = "Approved";
                    $ststyle = "success";
                } else {
                    $stname = "! Pending";
                    $ststyle = "danger";
                }
            }


            $compdtlqry = $db->getRecordsfromDatabase("addrs_1,addrs_2,addrs_3,gst_no", "pur_address", "sid=$billstate AND org_id=$org_id AND addrss_type='Billing Address' AND status='1'", "", "");
            $orgadd = array();
            while ($compdtlrec = $compdtlqry->fetch_assoc()) {
                $org_gst = $compdtlrec['gst_no'];
                $orgadd[] = $compdtlrec['addrs_1'];
                $orgadd[] = $compdtlrec['addrs_2'];
                $orgadd[] = $compdtlrec['addrs_3'];
            }
            $orgadd = array_filter($orgadd);
            $orgaddress = implode(',', $orgadd);

            if ($usrtype == 2) {
                $compdtlqry2 = $db->getRecordsfromDatabase("vendor_name,vendor_address,tin_no", "prj_vendor", "id=$user_id", "", "");
                while ($compdtlrec2 = $compdtlqry2->fetch_assoc()) {
                    $vendor_name = $compdtlrec2['vendor_name'];
                    $vendor_address = $compdtlrec2['vendor_address'];
                    $tin_no = $compdtlrec2['tin_no'];
                }

                $is_tds = $disrec['is_tds'];
                if ($is_tds == 1) {
                    $trs = $disrec['trs'];
                    $tprs = $disrec['tprs'];
                    $trspamnt = $disrec['trspamnt'];
                    $trspamnt = number_format((float)$trspamnt, 2, '.', '');
                    $subtypenm = $db->shownamefromidAlt("subtypenm", "fin_grouping_subtype", "id=$trs");
                    $subtypenm = ucwords(strtolower($subtypenm));
                }
            } else if ($usrtype == 3) {
                $compdtlqry2 = $db->getRecordsfromDatabase("transport_name,gstin,transport_person,bilcity,transport_address", "prj_transport", "id=$user_id", "", "");
                while ($compdtlrec2 = $compdtlqry2->fetch_assoc()) {
                    $vendor_name = $compdtlrec2['transport_name'];
                    $vendor_address = $compdtlrec2['transport_person'] . '<br>' . $compdtlrec2['bilcity'] . ', ' . $compdtlrec2['transport_address'];
                    $tin_no = $compdtlrec2['gstin'];
                }

                $project = $disrec['project'];
                $subproj = $disrec['subproj'];
                $descpp = $disrec['descpp'];
                $descp_commr = $disrec['descp_commr'];
                $descp_fin = $disrec['descp_fin'];
                $sproname = $db->shownamefromidAlt("spname", "prj_subproject", "id=$subproj");
                $sproname = ucwords(strtolower($sproname));
                //$pname=ucwords(strtolower($pname));
            }

            $fullname = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$created_by");
            $organisation = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$org_id");
        }
    } ?>

    <div class="row" style="padding:5px 0px;">
        <div class="col-md-12" style="padding:0px;">

            <div class="col-md-9" align="right">
                <form method="POST" action="pdfdownload2.php">
                    <input type="hidden" name="action" value="vend_inv_dtl">
                    <input type="hidden" name="usrtype" value="<?= $usrtype ?>">
                    <input type="hidden" name="dispatchid" value="<?= $dispatchid ?>">
                    <button type="submit" class="btn btn-primary" style="font-weight:600">PDF Download</button>
                </form>
            </div>
            <div class="col-md-2" align="right">
                <form method="POST" action="excelexport.php">
                    <input type="hidden" name="action" value="vend_inv_dtl">
                    <input type="hidden" name="usrtype" value="<?= $usrtype ?>">
                    <input type="hidden" name="dispatchid" value="<?= $dispatchid ?>">
                    <button type="submit" class="btn btn-warning" style="font-weight:600">Export to Excel</button>
                </form>
            </div>
            <div class="col-md-1" align="right" style="padding-left:0px;">
                <button onclick="printit()" class="btn btn-primary" style="font-weight:600">Print</button>
            </div>
        </div>
    </div>

    <div class="panel panel-success" style="margin-bottom:10px;" id="divtoprint">
        <style type="text/css">
            .addrs {
                width: 33%;
                word-wrap: break-word;
                vertical-align: top;
            }
        </style>
        <!-- <div class="panel-heading"><strong>Credit Note Details</div> -->
        <div class="panel-body" style="padding:5px;">
            <table width="100%" class="table table-bordered" style="margin-bottom:2px;">
                <tr>
                    <td colspan="3"><strong>Invoice Details</strong></td>
                </tr>
                <tr>
                    <td class="addrs">
                        <strong>Invoice No : </strong><?= $invoice_no ?><br>
                        <!-- <strong>PO No : </strong><?= $po_no ?><br> -->
                        <strong>Invoice Date : </strong><?= $format_invoice_date ?><br>
                        <strong>Entered By : </strong><?= $fullname ?><br>
                        <strong>Entry Date : </strong><?= $format_entry_date ?><br>
                        <?php if ($usrtype == 3) { ?>
                            <strong>Sub Project : </strong><?= $sproname ?>
                        <?php } ?>
                    </td>

                    <td class="addrs">
                        <strong>Organisation</strong><br>
                        <?= $organisation ?><br><?= $orgaddress ?><br>
                        <strong>GST No : </strong><?= $org_gst ?>
                    </td>
                    <td class="addrs">
                        <strong><?= $user_type_name ?></strong><br>
                        <?= $vendor_name ?><br><?= $vendor_address ?><br>
                        <strong>GST No : </strong><?= $tin_no ?>
                    </td>

                </tr>
            </table>
            <div class="table-responsive">
                <table width="100%" class="table table-bordered" style="margin-bottom:2px;">
                    <thead>
                        <tr class="success">
                            <th width="5%" align="center">S/N</th>
                            <th align="center">Particulars</th>
                            <th align="center" width="8%">HSN</th>
                            <th class="alright" width="8%">Qty</th>
                            <!-- <th width="6%" align="center">UOM</th> -->
                            <th width="10%" class="alright">Rate per Quantity</th>
                            <th width="11%" class="alright">Taxable Value</th>
                            <th width="11%" class="alright">IGST</th>
                            <th width="9%" class="alright">CGST</th>
                            <th width="9%" class="alright">SGST</th>
                            <th width="11%" class="alright">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sl = 0;
                        $tot_inv_val = 0;

                        if ($disitemcnt > 0) {
                            $tot_taxable = 0;
                            $tot_igst = 0;
                            $tot_cgst = 0;
                            $tot_sgst = 0;
                            $tot_gst = 0;
                            while ($disitemrec = $disitmqry->fetch_assoc()) {
                                //echo"<pre>";print_r($disitemrec);echo"</pre>";
                                $hsn = $disitemrec['hsn'];
                                $spname = $disitemrec['mat_name'];
                                $spname = ucwords(strtolower($spname));
                                $dispqnty = $disitemrec['qty'];
                                //$uom=$disitemrec['uom'];
                                $rate_per_qty = $disitemrec['rt'];
                                $igst = $disitemrec['igst'];
                                $cgst = $disitemrec['cgst'];
                                $sgst = $disitemrec['sgst'];
                                $tot_taxable += $disp_qty_amt = $disitemrec['taxable_amt'];

                                $tot_igst += $igst_amnt = $disitemrec['igstamnt'];
                                $tot_cgst += $cgst_amnt = $disitemrec['cgstamnt'];
                                $tot_sgst += $sgst_amnt = $disitemrec['sgstamnt'];
                                //$tot_gst+=$disitemrec['gstamnt'];
                                $total = $disitemrec['tot_amt'];

                                //$tottax=$igst_amnt+$cgst_amnt+$sgst_amnt;
                                //$total=$disp_qty_amt+$tottax;
                                $total = number_format((float)$total, 2, '.', '');
                                $tot_inv_val += $total;
                                $sl++; ?>
                                <tr>
                                    <td><?= $sl ?></td>
                                    <td><?= $spname ?></td>
                                    <td><?= $hsn ?></td>
                                    <td class="alright"><?= $dispqnty ?></td>
                                    <td class="alright">&#8377;<?= $rate_per_qty ?></td>
                                    <td class="alright">&#8377;<?= $disp_qty_amt ?></td>
                                    <td class="alright">
                                        &#8377;<?php if ($igst > 0) echo $igst_amnt . "<br>@" . $igst . "%";
                                                else echo $igst; ?>
                                    </td>
                                    <td class="alright">
                                        &#8377;<?php if ($cgst > 0) echo $cgst_amnt . "<br>@" . $cgst . "%";
                                                else echo $cgst; ?>
                                    </td>
                                    <td class="alright">
                                        &#8377;<?php if ($sgst > 0) echo $sgst_amnt . "<br>@" . $sgst . "%";
                                                else echo $sgst; ?>
                                    </td>
                                    <td class="alright">&#8377;<?= $total ?></td>
                                </tr>
                            <?php
                            }
                            $tot_gst = $tot_igst + $tot_cgst + $tot_sgst;
                            $tot_taxable = number_format((float)$tot_taxable, 2, '.', '');
                            $tot_igst = number_format((float)$tot_igst, 2, '.', '');
                            $tot_cgst = number_format((float)$tot_cgst, 2, '.', '');
                            $tot_sgst = number_format((float)$tot_sgst, 2, '.', '');
                            //$billed_tcs=number_format((float)$billed_tcs, 2, '.', '');
                            $tot_qnt_frmt = number_format((float)$tot_inv_val, 2, '.', '');
                            //$tot_inv_val+=$billed_tcs;
                            $tot_qnt_frmt2 = number_format((float)$tot_inv_val, 2, '.', '');
                            $tot_gst = number_format((float)$tot_gst, 2, '.', '');
                            ?>
                            <tr>
                                <td colspan="5" class="alright"><strong>Total</strong></td>
                                <td class="alright"><strong>&#8377;<?= $tot_taxable ?></strong></td>
                                <td class="alright"><strong>&#8377;<?= $tot_igst ?></strong></td>
                                <td class="alright"><strong>&#8377;<?= $tot_cgst ?></strong></td>
                                <td class="alright"><strong>&#8377;<?= $tot_sgst ?></strong></td>
                                <td class="alright"><strong>&#8377;<?= $tot_qnt_frmt ?></strong></td>
                            </tr>
                            <tr>
                                <td colspan="9" class="alright"><strong>Total Taxable</strong></td>
                                <td class="alright"><strong>&#8377;<?= $tot_taxable ?></strong></td>
                            </tr>
                            <tr>
                                <td colspan="9" class="alright"><strong>Total GST</strong></td>
                                <td class="alright"><strong>&#8377;<?= $tot_gst ?></strong></td>
                            </tr>
                            <?php if ($is_tcs > 0) { ?>
                                <tr>
                                    <td colspan="9" class="alright"><strong>TCS</strong></td>
                                    <td class="alright"><strong>&#8377;<?= $billed_tcs ?></strong></td>
                                </tr>
                            <?php } ?>
                            <tr>
                                <td colspan="9" class="alright"><strong>Total Amount</strong></td>
                                <td class="alright"><strong>&#8377;<?= $tot_qnt_frmt2 ?></strong></td>
                            </tr>
                            <?php if ($is_tds == 1) { ?>
                                <tr>
                                    <td colspan="9" class="alright"><strong><?= $subtypenm ?> @ <?= $tprs ?> %</strong></td>
                                    <td class="alright"><strong>&#8377;<?= $trspamnt ?></strong></td>
                                </tr>
                            <?php } ?>
                            <tr>
                                <td colspan="10">
                                    <div class="alert alert-<?= $ststyle ?> noprint" align="center" style="padding:5px !important;font-size: 12px;margin-bottom:0;">
                                        <strong><?= $stname ?></strong>
                                    </div>
                                </td>
                            </tr>
                            <?php if ($usrtype == 3) { ?>
                                <tr>
                                    <td colspan="10"><strong>Description : </strong><?= $descpp ?></td>
                                </tr>
                                <tr>
                                    <td colspan="10"><strong>Commerce Description : </strong><?= $descp_commr ?></td>
                                </tr>
                                <tr>
                                    <td colspan="10"><strong>Finance Description : </strong><?= $descp_fin ?></td>
                                </tr>
                            <?php } ?>
                        <?php } else { ?>
                            <tr>
                                <td colspan="10" align="center">
                                    <strong style="color:red;">! No Record Found</strong>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
    <script type="text/javascript">
        function printit() {
            var divToPrint = document.getElementById('divtoprint');
            var newWin = window.open('', 'Print-Window');
            newWin.document.open();
            newWin.document.write('<html><head></head><style>table, td, th{border: 1px solid black;border-collapse: collapse;padding:5px;font-size:12px;} .noprint{display:none;} .alright{text-align: right;}</style><body onload="window.print()">' + divToPrint.innerHTML + '</body></html>');
            newWin.document.close();
            setTimeout(function() {
                newWin.close();
            }, 10);
        }
    </script>
<?php
} else if ($action == "gstInvDtls") {
    $dispatchid = $_REQUEST['invid'];
    $usrtype = $_REQUEST['usrtype'];
    //if($usrtype==1)$user_type_name="Supplier";
    if ($usrtype == 2) $user_type_name = "Vendor";
    else if ($usrtype == 3) $user_type_name = "Transporter";
    //else if($usrtype==4)$user_type_name="Employee";
    else if ($usrtype == 5) $user_type_name = "Local Supplier";
    //else if($usrtype==11)$user_type_name="Customer";


    if ($usrtype == 2) { //Vendor
        $disquery = $db->getRecordsfromDatabase("vendornm AS user_id,billstate,org,invno,userdt AS inv_date,cdt AS entry_date,status,empcode AS created_by", "fin_voucher", "id=$dispatchid", "", "");
        $disitmqry = $db->getRecordsfromDatabase("a.qty,a.rt,a.igst,a.cgst,a.sgst,a.amnt AS taxable_amt,a.igstamnt,a.cgstamnt,a.sgstamnt,a.totl AS tot_amt,b.spname AS mat_name", "fin_voucher_details a LEFT JOIN prj_subproject b ON a.subproj=b.id", "a.voucher_id=$dispatchid", "a.id DESC", "");
    } else if ($usrtype == 3) { //transporte AS mat_idr
        $disquery = $db->getRecordsfromDatabase("transporter AS user_id,billstate,org,invno,userdate AS inv_date,cdat AS entry_date,status,empcode AS created_by,project,subproj,descpp,descp_commr,descp_fin", "transport_entry", "id=$dispatchid", "", "");
        $disitmqry = $db->getRecordsfromDatabase("a.hsn,a.qty,a.rt,a.igst,a.cgst,a.sgst,a.amnt AS taxable_amt,a.igstamnt,a.cgstamnt,a.sgstamnt,a.totalamnt AS tot_amt,b.subtypenm AS mat_name", "transport_details a LEFT JOIN fin_grouping_subtype b ON a.transportig_charg=b.id", "a.trans_inv_id=$dispatchid", "a.id DESC", "");
    } else if ($usrtype == 5) { //local supplier
        $disquery = $db->getRecordsfromDatabase("suplr_comp_nm AS user_id,stateid AS billstate,orgid AS org,invc_no AS invno,suplr_dt AS inv_date,created_on AS entry_date,status,created_by,NULL AS project,NULL AS subproj,NULL AS descpp,NULL AS descp_commr,NULL AS descp_fin", "exp_suplr_bill_entry", "id=$dispatchid", "", "");
        $disitmqry = $db->getRecordsfromDatabase("a.hsn,a.qty,a.rate AS rt,a.igstprcnt AS igst,a.cgstprcnt AS cgst,a.sgstprcnt AS sgst,a.amount AS taxable_amt,a.igstamnt,a.cgstamnt,a.sgstamnt,a.finalamnt AS tot_amt,b.material_name AS mat_name", "exp_splrbill_amount_dtl a LEFT JOIN prj_material b ON a.entity=b.id", "a.splrbllentryid=$dispatchid", "a.id DESC", "");
    }


    $disitemcnt = $disitmqry->num_rows;
    //echo"disitemcnt=".$disitemcnt;
    if ($disitemcnt > 0) {
        while ($disrec = $disquery->fetch_assoc()) {
            $user_id = $disrec['user_id'];
            $billstate = $disrec['billstate'];
            $org_id = $disrec['org'];
            $invoice_no = $disrec['invno'];
            $invoice_date = $disrec['inv_date'];
            $cdt = $disrec['entry_date'];
            $format_entry_date = date("d M Y", strtotime($cdt));
            $format_invoice_date = date("d M Y", strtotime($invoice_date));
            $status = $disrec['status']; //3:Final Approved
            $created_by = $disrec['created_by'];
            //$approved_by_id=$disrec['approved_by_id'];
            if ($usrtype == 5 && $status == 1) {
                $stname = "Approved";
                $ststyle = "success";
            } else if ($status == 3) {
                $stname = "Approved";
                $ststyle = "success";
            } else {
                $stname = "! Pending";
                $ststyle = "danger";
            }



            $compdtlqry = $db->getRecordsfromDatabase("addrs_1,addrs_2,addrs_3,gst_no", "pur_address", "sid=$billstate AND org_id=$org_id AND addrss_type='Billing Address' AND status='1'", "", "");
            $orgadd = array();
            while ($compdtlrec = $compdtlqry->fetch_assoc()) {
                $org_gst = $compdtlrec['gst_no'];
                $orgadd[] = $compdtlrec['addrs_1'];
                $orgadd[] = $compdtlrec['addrs_2'];
                $orgadd[] = $compdtlrec['addrs_3'];
            }
            $orgadd = array_filter($orgadd);
            $orgaddress = implode(',', $orgadd);

            if ($usrtype == 2) {
                $compdtlqry2 = $db->getRecordsfromDatabase("vendor_name,vendor_address,tin_no", "prj_vendor", "id=$user_id", "", "");
                while ($compdtlrec2 = $compdtlqry2->fetch_assoc()) {
                    $vendor_name = $compdtlrec2['vendor_name'];
                    $vendor_address = $compdtlrec2['vendor_address'];
                    $tin_no = $compdtlrec2['tin_no'];
                }
            } else if ($usrtype == 3) {
                $compdtlqry2 = $db->getRecordsfromDatabase("transport_name,gstin,transport_person,bilcity,transport_address", "prj_transport", "id=$user_id", "", "");
                while ($compdtlrec2 = $compdtlqry2->fetch_assoc()) {
                    $vendor_name = $compdtlrec2['transport_name'];
                    $vendor_address = $compdtlrec2['transport_person'] . '<br>' . $compdtlrec2['bilcity'] . ', ' . $compdtlrec2['transport_address'];
                    $tin_no = $compdtlrec2['gstin'];
                }

                $project = $disrec['project'];
                $subproj = $disrec['subproj'];
                $descpp = $disrec['descpp'];
                $descp_commr = $disrec['descp_commr'];
                $descp_fin = $disrec['descp_fin'];
                //$pname=$db->shownamefromidAlt("pname","prj_project","id=$project");
                $sproname = $db->shownamefromidAlt("spname", "prj_subproject", "id=$subproj");
                $sproname = ucwords(strtolower($sproname));
                //$pname=ucwords(strtolower($pname));
            } else if ($usrtype == 5) {
                $compdtlqry2 = $db->getRecordsfromDatabase("companynm,biladd,gstin", "fin_local_supplier", "id=$user_id", "", "");
                while ($compdtlrec2 = $compdtlqry2->fetch_assoc()) {
                    $vendor_name = $compdtlrec2['companynm'];
                    $vendor_address = $compdtlrec2['biladd'];
                    $tin_no = $compdtlrec2['gstin'];
                }
            }

            //$orgstatename=$db->shownamefromidAlt("sname","prj_state","id=$sid");
            $fullname = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$created_by");
            //$custstname=$db->shownamefromidAlt("sname","crmwtp_state","id=$bilstate");
            $organisation = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$org_id");
        }
    } ?>

    <div class="row" style="padding:5px 0px;">
        <div class="col-md-12" style="padding:0px;">
            <!-- <div class="alert alert-<?= $ststyle ?>" align="center" style="padding:5px !important;font-size: 14px;margin-bottom:10px;">
            <strong><?= $stname ?></strong>
        </div> -->
            <div class="col-md-9" align="right">
                <form method="POST" action="pdfdownload2.php">
                    <input type="hidden" name="action" value="vend_inv_dtl">
                    <input type="hidden" name="usrtype" value="<?= $usrtype ?>">
                    <input type="hidden" name="dispatchid" value="<?= $dispatchid ?>">
                    <button type="submit" class="btn btn-primary" style="font-weight:600">PDF Download</button>
                </form>
            </div>
            <div class="col-md-2" align="right">
                <form method="POST" action="excelexport.php">
                    <input type="hidden" name="action" value="vend_inv_dtl">
                    <input type="hidden" name="usrtype" value="<?= $usrtype ?>">
                    <input type="hidden" name="dispatchid" value="<?= $dispatchid ?>">
                    <button type="submit" class="btn btn-warning" style="font-weight:600">Export to Excel</button>
                </form>
            </div>
            <div class="col-md-1" align="right" style="padding-left:0px;">
                <button onclick="printit()" class="btn btn-primary" style="font-weight:600">Print</button>
            </div>
        </div>
    </div>

    <div class="panel panel-success" style="margin-bottom:10px;" id="divtoprint">
        <style type="text/css">
            .addrs {
                width: 33%;
                word-wrap: break-word;
                vertical-align: top;
            }
        </style>
        <!-- <div class="panel-heading"><strong>Credit Note Details</div> -->
        <div class="panel-body" style="padding:5px;">
            <table width="100%" class="table table-bordered" style="margin-bottom:2px;">
                <tr>
                    <td colspan="3"><strong>Invoice Details</strong></td>
                </tr>
                <tr>
                    <td class="addrs">
                        <strong>Invoice No : </strong><?= $invoice_no ?><br>
                        <!-- <strong>PO No : </strong><?= $po_no ?><br> -->
                        <strong>Invoice Date : </strong><?= $format_invoice_date ?><br>
                        <strong>Entered By : </strong><?= $fullname ?><br>
                        <strong>Entry Date : </strong><?= $format_entry_date ?><br>
                        <?php if ($usrtype == 3) { ?>
                            <strong>Sub Project : </strong><?= $sproname ?>
                        <?php } ?>
                    </td>
                    <!-- <td>
            <strong>Transporter : </strong><?= $transporter ?><br>
            <strong>LR No : </strong><?= $lr_no ?><br>
            <strong>Vehicle No : </strong><?= $vehicle_no ?><br>
            <strong>Mode : </strong><?= $mode ?><br>
            <strong>Driver Name : </strong><?= $driver_name ?><br>
            <strong>Driver No : </strong><?= $driver_contno ?>
          </td> -->
                    <td class="addrs">
                        <strong>Organisation</strong><br>
                        <?= $organisation ?><br><?= $orgaddress ?><br>
                        <strong>GST No : </strong><?= $org_gst ?>
                    </td>
                    <td class="addrs">
                        <strong><?= $user_type_name ?></strong><br>
                        <?= $vendor_name ?><br><?= $vendor_address ?><br>
                        <strong>GST No : </strong><?= $tin_no ?>
                    </td>

                </tr>
            </table>
            <table width="100%" class="table table-bordered" style="margin-bottom:2px;">
                <thead>
                    <tr class="success">
                        <th width="5%" align="center">S/N</th>
                        <th align="center">Particulars</th>
                        <th align="center" width="8%">HSN</th>
                        <th class="alright" width="8%">Qty</th>
                        <!-- <th width="6%" align="center">UOM</th> -->
                        <th width="10%" class="alright">Rate per Quantity</th>
                        <th width="11%" class="alright">Taxable Value</th>
                        <th width="11%" class="alright">IGST</th>
                        <th width="9%" class="alright">CGST</th>
                        <th width="9%" class="alright">SGST</th>
                        <th width="11%" class="alright">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sl = 0;
                    $tot_inv_val = 0;

                    if ($disitemcnt > 0) {
                        $tot_taxable = 0;
                        $tot_igst = 0;
                        $tot_cgst = 0;
                        $tot_sgst = 0;
                        $tot_gst = 0;
                        while ($disitemrec = $disitmqry->fetch_assoc()) {
                            //echo"<pre>";print_r($disitemrec);echo"</pre>";
                            $hsn = $disitemrec['hsn'];
                            $spname = $disitemrec['mat_name'];
                            $spname = ucwords(strtolower($spname));
                            $dispqnty = $disitemrec['qty'];
                            //$uom=$disitemrec['uom'];
                            $rate_per_qty = $disitemrec['rt'];
                            $igst = $disitemrec['igst'];
                            $cgst = $disitemrec['cgst'];
                            $sgst = $disitemrec['sgst'];
                            $tot_taxable += $disp_qty_amt = $disitemrec['taxable_amt'];

                            $tot_igst += $igst_amnt = $disitemrec['igstamnt'];
                            $tot_cgst += $cgst_amnt = $disitemrec['cgstamnt'];
                            $tot_sgst += $sgst_amnt = $disitemrec['sgstamnt'];
                            //$tot_gst+=$disitemrec['gstamnt'];
                            $total = $disitemrec['tot_amt'];

                            //$tottax=$igst_amnt+$cgst_amnt+$sgst_amnt;
                            //$total=$disp_qty_amt+$tottax;
                            $total = number_format((float)$total, 2, '.', '');
                            $tot_inv_val += $total;
                            $sl++;
                    ?>
                            <tr>
                                <td><?= $sl ?></td>
                                <td><?= $spname ?></td>
                                <td><?= $hsn ?></td>
                                <td class="alright"><?= $dispqnty ?></td>
                                <td class="alright">&#8377;<?= $rate_per_qty ?></td>
                                <td class="alright">&#8377;<?= $disp_qty_amt ?></td>
                                <td class="alright">
                                    &#8377;<?php if ($igst > 0) echo $igst_amnt . "<br>@" . (int)$igst . "%";
                                            else echo $igst; ?>
                                </td>
                                <td class="alright">
                                    &#8377;<?php if ($cgst > 0) echo $cgst_amnt . "<br>@" . (int)$cgst . "%";
                                            else echo $cgst; ?>
                                </td>
                                <td class="alright">
                                    &#8377;<?php if ($sgst > 0) echo $sgst_amnt . "<br>@" . (int)$sgst . "%";
                                            else echo $sgst; ?>
                                </td>
                                <td class="alright">&#8377;<?= $total ?></td>
                            </tr>
                        <?php
                        }
                        $tot_gst = $tot_igst + $tot_cgst + $tot_sgst;
                        $tot_taxable = number_format((float)$tot_taxable, 2, '.', '');
                        $tot_igst = number_format((float)$tot_igst, 2, '.', '');
                        $tot_cgst = number_format((float)$tot_cgst, 2, '.', '');
                        $tot_sgst = number_format((float)$tot_sgst, 2, '.', '');
                        //$billed_tcs=number_format((float)$billed_tcs, 2, '.', '');
                        $tot_qnt_frmt = number_format((float)$tot_inv_val, 2, '.', '');
                        //$tot_inv_val+=$billed_tcs;
                        $tot_qnt_frmt2 = number_format((float)$tot_inv_val, 2, '.', '');
                        $tot_gst = number_format((float)$tot_gst, 2, '.', '');
                        ?>
                        <tr>
                            <td colspan="5" class="alright"><strong>Total</strong></td>
                            <td class="alright"><strong>&#8377;<?= $tot_taxable ?></strong></td>
                            <td class="alright"><strong>&#8377;<?= $tot_igst ?></strong></td>
                            <td class="alright"><strong>&#8377;<?= $tot_cgst ?></strong></td>
                            <td class="alright"><strong>&#8377;<?= $tot_sgst ?></strong></td>
                            <td class="alright"><strong>&#8377;<?= $tot_qnt_frmt ?></strong></td>
                        </tr>
                        <tr>
                            <td colspan="9" class="alright"><strong>Total Taxable</strong></td>
                            <td class="alright"><strong>&#8377;<?= $tot_taxable ?></strong></td>
                        </tr>
                        <tr>
                            <td colspan="9" class="alright"><strong>Total GST</strong></td>
                            <td class="alright"><strong>&#8377;<?= $tot_gst ?></strong></td>
                        </tr>
                        <?php if ($is_tcs > 0) { ?>
                            <tr>
                                <td colspan="9" class="alright"><strong>TCS</strong></td>
                                <td class="alright"><strong>&#8377;<?= $billed_tcs ?></strong></td>
                            </tr>
                        <?php } ?>
                        <tr>
                            <td colspan="9" class="alright"><strong>Total Amount</strong></td>
                            <td class="alright"><strong>&#8377;<?= $tot_qnt_frmt2 ?></strong></td>
                        </tr>
                        <tr>
                            <td colspan="10">
                                <div class="alert alert-<?= $ststyle ?> noprint" align="center" style="padding:5px !important;font-size: 12px;margin-bottom:0;">
                                    <strong><?= $stname ?></strong>
                                </div>
                            </td>
                        </tr>
                        <?php if ($usrtype == 3) { ?>
                            <tr>
                                <td colspan="10"><strong>Description : </strong><?= $descpp ?></td>
                            </tr>
                            <tr>
                                <td colspan="10"><strong>Commerce Description : </strong><?= $descp_commr ?></td>
                            </tr>
                            <tr>
                                <td colspan="10"><strong>Finance Description : </strong><?= $descp_fin ?></td>
                            </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="10" align="center">
                                <strong style="color:red;">! No Record Found</strong>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
    <script type="text/javascript">
        function printit() {
            var divToPrint = document.getElementById('divtoprint');
            var newWin = window.open('', 'Print-Window');
            newWin.document.open();
            newWin.document.write('<html><head></head><style>table, td, th{border: 1px solid black;border-collapse: collapse;padding:5px;font-size:12px;} .noprint{display:none;} .alright{text-align: right;}</style><body onload="window.print()">' + divToPrint.innerHTML + '</body></html>');
            newWin.document.close();
            setTimeout(function() {
                newWin.close();
            }, 10);
        }
    </script>
<?php
} else if ($action == "vendExpDtls") {
    $type = $_REQUEST['type'];
    $expid = $_REQUEST['expid'];
    $usrtype = $_REQUEST['usrtype']; //2:vendor
    if ($usrtype == 1) $user_type_name = "Supplier";
    else if ($usrtype == 2) $user_type_name = "Vendor";
    else if ($usrtype == 3) $user_type_name = "Transporter";
    else if ($usrtype == 4) $user_type_name = "Employee";
    else if ($usrtype == 11) $user_type_name = "Customer";

    if ($usrtype == 4 && $type == 1) $typee = "Invoice";
    else if ($usrtype == 4 && $type == 2) $typee = "Payment";
    else $typee = "Expense";

    //echo"<br>expid=".$expid;
    $creditqry = $db->getRecordsfromDatabase("*", "exp_journal_expenditure", "journal_id=$expid", "", "");
    $crednoteqry = $db->getRecordsfromDatabase("*", "exp_journal_entry", "id=$expid", "", "");
    $credcnt = $creditqry->num_rows;

    if ($credcnt > 0) {
        while ($crenoterec = $crednoteqry->fetch_assoc()) {
            $exp_no = $crenoterec['ref_no'];
            if ($exp_no == "") $cnno = "XXXXXXXXXXXX";
            else $cnno = $exp_no;
            $exp_shtno = $crenoterec['shtno'];
            $exp_for_id = $crenoterec['employee_name'];
            $narration = $crenoterec['msg'];
            $narration = ucfirst(strtolower($narration));
            //$return_date=$crenoterec['dt'];
            $to_org_id = $crenoterec['organisation'];
            $projectid = $crenoterec['project'];
            //$subproject=$crenoterec['subproject'];
            $status = $crenoterec['finl_aprvl'];
            $created_by = $crenoterec['entered_by'];
            //$format_return_date=date("d M Y",strtotime($return_date));
            if ($status == 1) {
                $stname = "Approved";
                $ststyle = "success";
            } else if ($status == 0) {
                $stname = "! Pending";
                $ststyle = "warning";
            }

            $fullname = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$created_by");
            $exp_for_empname = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$exp_for_id");
            $organisation = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$to_org_id");
            $pname = $db->shownamefromidAlt("pname", "prj_project", "id=$projectid");
        }
    } ?>

    <div class="row" style="padding:5px 0px;">
        <div class="col-md-12" style="padding:0px;">
            <!-- <div class="alert alert-<?= $ststyle ?>" align="center" style="padding:5px !important;font-size: 14px;margin-bottom:10px;">
            <strong><?= $stname ?></strong>
        </div> -->
            <div class="col-md-9" align="right">
                <form method="POST" action="pdfdownload2.php">
                    <input type="hidden" name="action" value="vendexpdtl">
                    <input type="hidden" name="usrtype" value="<?= $usrtype ?>">
                    <input type="hidden" name="type" value="<?= $type ?>">
                    <input type="hidden" name="expid" value="<?= $expid ?>">
                    <!-- <input type="hidden" name="dispatchid" value="<?= $dispatchid ?>"> -->
                    <button type="submit" class="btn btn-primary" style="font-weight:600">PDF Download</button>
                </form>
            </div>
            <div class="col-md-2" align="right">
                <form method="POST" action="excelexport.php">
                    <input type="hidden" name="action" value="vendexpdtl">
                    <input type="hidden" name="usrtype" value="<?= $usrtype ?>">
                    <input type="hidden" name="type" value="<?= $type ?>">
                    <input type="hidden" name="expid" value="<?= $expid ?>">
                    <!-- <input type="hidden" name="dispatchid" value="<?= $dispatchid ?>"> -->
                    <button type="submit" class="btn btn-warning" style="font-weight:600">Export to Excel</button>
                </form>
            </div>
            <div class="col-md-1" align="right" style="padding-left:0px;">
                <button onclick="printit()" class="btn btn-primary" style="font-weight:600">Print</button>
            </div>
        </div>
    </div>

    <div class="panel panel-success" style="margin-bottom:10px;" id="divtoprint">
        <!-- <div class="panel-heading"><strong>Credit Note Details</div> -->
        <div class="panel-body" style="padding:5px;">
            <table width="100%" class="table table-bordered" style="margin-bottom:2px;">
                <tr>
                    <td colspan="2"><strong><?= $typee ?> Details</strong></td>
                </tr>
                <tr>
                    <td>
                        <strong>Reference No : </strong><?= $cnno ?><br>
                        <strong>Exp Sheet No : </strong><?= $exp_shtno ?><br>
                        <!-- <strong>Expense Date : </strong><?= $format_return_date ?><br> -->
                        <strong>Entered By : </strong><?= $fullname ?><br>
                    </td>
                    <td>
                        <strong>Organisation : </strong><?= $organisation ?><br>
                        <strong>Project : </strong><?= $pname ?><br>
                        <strong>Expense For : </strong><?= $exp_for_empname ?>
                    </td>
                </tr>
            </table>
            <table width="100%" class="table table-bordered" style="margin-bottom:2px;">
                <thead>
                    <tr class="success">
                        <th width="5%" align="center">S/N</th>
                        <th width="80%" align="center">Expense Reason</th>
                        <th width="15%" class="alright">Expense Date</th>
                        <th width="15%" class="alright">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sl = 0;
                    $tot_qnt = 0;

                    if ($credcnt > 0) {
                        $tot_amnt = 0;
                        while ($creditrec = $creditqry->fetch_assoc()) {
                            //print_r($creditrec);
                            $id = $creditrec['id'];
                            $expense_reasons = $creditrec['expense_reasons'];
                            $suppid = $creditrec['expense_reasons_subgroup'];
                            $return_date = $creditrec['exp_dt'];
                            $format_return_date = date("d M Y", strtotime($return_date));
                            //============updated code===========
                            $headname = $db->shownamefromidAlt("subtypenm", "fin_grouping_subtype", "id=$expense_reasons");
                            $col_nm = $db->shownamefromidAlt("col_nm", "fin_grouping_subtype", "id=$expense_reasons");
                            if ($col_nm != "") {
                                $lnkwith = $db->shownamefromidAlt("lnkwith", "fin_grouping_subtype", "id=$expense_reasons");
                                $user_name = $db->shownamefromidAlt($col_nm, $lnkwith, "id=$suppid");
                            } else {
                                $user_name = $headname;
                            }
                            $user_name = ucwords(strtolower($user_name));
                            $headname = ucwords(strtolower($headname));
                            //============updated code===========

                            // if($expense_reasons==1)$user_name=$db->shownamefromidAlt("supplier_name","prj_supplier","id=$suppid");
                            // else if($expense_reasons==2)$user_name=$db->shownamefromidAlt("vendor_name","prj_vendor","id=$suppid");
                            // else if($expense_reasons==3)$user_name=$db->shownamefromidAlt("transport_name","prj_transport","id=$suppid");
                            // else if($expense_reasons==4)$user_name=$db->shownamefromidAlt("fullname","mstr_emp","id=$suppid");
                            // else if($expense_reasons==11)$user_name=$db->shownamefromidAlt("companynm","fin_customers","id=$suppid");
                            // else $user_name=ucwords(strtolower($db->shownamefromidAlt("subtypenm","fin_grouping_subtype","id=$expense_reasons")));

                            $tot_amnt += $amount = $creditrec['amount'];
                            $amount = number_format((float)$amount, 2, '.', '');
                            $sl++;
                    ?>
                            <tr>
                                <td><?= $sl ?></td>
                                <td><?= $user_name . " (" . $headname . ")" ?></td>
                                <td class="alright"><?= $format_return_date ?></td>
                                <td class="alright">&#8377;<?= $amount ?></td>
                            </tr>
                        <?php
                        }
                        //$tot_gst=$tot_igst+$tot_cgst+$tot_sgst;
                        $tot_amnt = number_format((float)$tot_amnt, 2, '.', '');
                        ?>
                        <tr>
                            <td colspan="3" class="alright"><strong>Total</strong></td>
                            <td class="alright"><strong>&#8377;<?= $tot_amnt ?></strong></td>
                        </tr>
                        <tr>
                            <td colspan="4"><strong>Narration : </strong><?= $narration ?></td>
                        </tr>
                        <tr>
                            <td colspan="4">
                                <div class="alert alert-<?= $ststyle ?>" align="center" style="padding:5px !important;font-size: 12px;margin-bottom:0;">
                                    <strong><?= $stname ?></strong>
                                </div>
                            </td>
                        </tr>
                    <?php } else { ?>
                        <tr>
                            <td colspan="4" align="center">
                                <strong style="color:red;">! No Record Found</strong>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
    <script type="text/javascript">
        function printit() {
            var divToPrint = document.getElementById('divtoprint');
            var newWin = window.open('', 'Print-Window');
            newWin.document.open();
            newWin.document.write('<html><head></head><style>table, td, th{border: 1px solid black;border-collapse: collapse;padding:5px;font-size:12px;} .noprint{display:none;} .alright{text-align: right;}</style><body onload="window.print()">' + divToPrint.innerHTML + '</body></html>');
            newWin.document.close();
            setTimeout(function() {
                newWin.close();
            }, 10);
        }
    </script>
<?php
} else  if ($action == "vendPmtDtls") {
    $pmtid = $_REQUEST['pmtid'];
    $usrtype = $_REQUEST['usrtype']; //2:vendor
    $trnscto = $db->shownamefromidAlt("trnscto", "fin_payment_entry", "id=$pmtid");
    if ($usrtype == 1) {
        $user_type_name = "Supplier";
        if ($trnscto == 'Others') {
            $pdtlqry = $db->getRecordsfromDatabase("a.id,a.payment_mode,a.orgnsn_name,a.pmt_no,a.bankacc_id,b.particlr AS userid,a.preqnum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn", "fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_statement_preview d ON a.statement_id=d.id", "a.id=$pmtid AND b.othrhd=1", "", "");
        } else if ($trnscto == 'Supplier') {
            $pdtlqry = $db->getRecordsfromDatabase("a.id,a.payment_mode,a.orgnsn_name,a.pmt_no,a.bankacc_id,b.suplrnm AS userid,b.ponum AS preqnum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn", "fin_payment_entry a INNER JOIN fin_payment_entry_supplier b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_statement_preview d ON a.statement_id=d.id", "a.id=$pmtid", "", "");
        }
    } else if ($usrtype == 2) {
        $user_type_name = "Vendor";
        if ($trnscto == 'Others') {
            $pdtlqry = $db->getRecordsfromDatabase("a.id,a.payment_mode,a.orgnsn_name,a.pmt_no,a.bankacc_id,b.particlr AS userid,a.preqnum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn", "fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_statement_preview d ON a.statement_id=d.id", "a.id=$pmtid AND b.othrhd=2", "", "");
        } else if ($trnscto == 'Vendor') {
            $pdtlqry = $db->getRecordsfromDatabase("a.id,a.payment_mode,b.jobodr_num,a.orgnsn_name,a.pmt_no,a.bankacc_id,b.vndrnm AS userid,a.preqnum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn", "fin_payment_entry a INNER JOIN fin_payment_entry_vendor b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_statement_preview d ON a.statement_id=d.id", "a.id=$pmtid", "", "");
        }
    } else if ($usrtype == 3) {
        $user_type_name = "Transporter";
        if ($trnscto == 'Others') {
            $pdtlqry = $db->getRecordsfromDatabase("a.id,a.payment_mode,a.orgnsn_name,a.pmt_no,a.bankacc_id,b.particlr AS userid,a.preqnum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn", "fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_statement_preview d ON a.statement_id=d.id", "a.id=$pmtid AND b.othrhd=3", "", "");
        } else if ($trnscto == 'Transporter') {
            $pdtlqry = $db->getRecordsfromDatabase("a.id,a.payment_mode,a.orgnsn_name,a.pmt_no,a.bankacc_id,b.trnsprtrnm AS userid,a.preqnum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn", "fin_payment_entry a INNER JOIN fin_payment_entry_transporter b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_statement_preview d ON a.statement_id=d.id", "a.id=$pmtid", "", "");
        }
    } else if ($usrtype == 6) {
        $user_type_name = "GST";
        /*if($trnscto=='Others'){
        $pdtlqry=$db->getRecordsfromDatabase("a.id,a.payment_mode,a.orgnsn_name,a.pmt_no,a.bankacc_id,b.particlr AS userid,a.preqnum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn","fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_statement_preview d ON a.statement_id=d.id","a.id=$pmtid AND b.othrhd=3","","");
      }
      else*/
        if ($trnscto == 'GST') {
            $pdtlqry = $db->getRecordsfromDatabase("a.id,a.payment_mode,a.orgnsn_name,a.pmt_no,a.bankacc_id,b.gstnum AS userid,a.preqnum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn", "fin_payment_entry a INNER JOIN fin_payment_entry_gst b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_statement_preview d ON a.statement_id=d.id", "a.id=$pmtid", "", "");
        }
    } else if ($usrtype == 4) {
        $user_type_name = "Employee";
        if ($trnscto == 'Others') {
            $pdtlqry = $db->getRecordsfromDatabase("a.id,a.payment_mode,a.orgnsn_name,a.pmt_no,a.bankacc_id,b.particlr AS userid,a.preqnum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn", "fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_statement_preview d ON a.statement_id=d.id", "a.id=$pmtid AND FIND_IN_SET(b.othrhd, '$Empsubtypes2')", "", "");
        } else if ($trnscto == 'Expense') {
            $pdtlqry = $db->getRecordsfromDatabase("a.id,a.payment_mode,a.orgnsn_name,a.pmt_no,a.bankacc_id,b.expns_for AS userid,a.preqnum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn", "fin_payment_entry a INNER JOIN fin_payment_entry_expense b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_statement_preview d ON a.statement_id=d.id", "a.id=$pmtid", "", "");
        }
    } else if ($usrtype == 11) $user_type_name = "Customer";

    $pdtcnt = $pdtlqry->num_rows;
    if ($pdtcnt > 0) {
        while ($pdtlrec = $pdtlqry->fetch_assoc()) {
            // echo"<pre>";print_r($pdtlrec);echo"</pre>";
            $paymentEntId = $pdtlrec['id'];
            $payment_mode = $pdtlrec['payment_mode'];
            $orgnsn_name = $pdtlrec['orgnsn_name'];
            $bankacc_id = $pdtlrec['bankacc_id'];
            $userid = $pdtlrec['userid'];
            $preqnum = $pdtlrec['preqnum'];
            $upload_by = $pdtlrec['upload_by'];
            $upload_dt = $pdtlrec['upload_dt'];
            $pr_num = $pdtlrec['pr_num'];
            $account_num = $pdtlrec['account_num'];
            $transac_type = $pdtlrec['transac_type'];
            $transac_amt = $pdtlrec['transac_amt'];
            $transac_dt = $pdtlrec['transac_dt'];
            $payee_name = $pdtlrec['payee_name'];
            $reference = $pdtlrec['pmt_no'];
            $dscrptn = $pdtlrec['dscrptn'];
            $transac_dt = date("d-m-Y", strtotime($transac_dt));
            $upload_dt = date("d-m-Y", strtotime($upload_dt));
            if ($trnscto == 'Vendor') {
                $jobodr_num = $pdtlrec['jobodr_num'];
            }

            $accnm = $db->shownamefromidAlt("accnm", "fin_bankaccount", "id=$bankacc_id");
            $organisation = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$orgnsn_name");
            if ($usrtype == 1) $user_name = $db->shownamefromidAlt("supplier_name", "prj_supplier", "id=$userid");
            if ($usrtype == 2) $user_name = $db->shownamefromidAlt("vendor_name", "prj_vendor", "id=$userid");
            if ($usrtype == 3) $user_name = $db->shownamefromidAlt("transport_name", "prj_transport", "id=$userid");
            if ($usrtype == 4) $user_name = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$userid");
            if ($usrtype == 6) $user_name = $userid;
            $fullname = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$upload_by");
        }
        if ($payment_mode == 'Online' || $payment_mode == 'online') {
            $sqlOn = mysqli_query($con, "SELECT `id`, `makerid`, `checkid`, `payment_by` FROM `fin_online_payment_details` WHERE request_number = '$preqnum' ORDER BY `fin_online_payment_details`.`id` DESC");
            $rowC = mysqli_num_rows($sqlOn);
            if ($rowC > 0) {
                while ($fetchOn = mysqli_fetch_object($sqlOn)) {

                    $id = $fetchOn->id ? $fetchOn->id : '';  // Default to empty string if NULL
                    $makerid = $fetchOn->makerid ? $fetchOn->makerid : '<font color="red">Not Available</font>';
                    $checkid = $fetchOn->checkid ? $fetchOn->checkid : '<font color="red">Not Available</font>';
                    $payment_by = $fetchOn->payment_by ? $fetchOn->payment_by : '';
                    $payment_by = $db->shownamefromidAlt('fullname', 'mstr_emp', "id=$payment_by");
                }
            } else {
                $id = '';
                $makerid = '<font color="darkred">Request Number & data Not available</font>';
                $checkid = '<font color="darkred">Request Number & data Not available</font>';
                $payment_by = '<font color="darkred">Reqeust Number & data Not available</font>';
            }
            $paymentMode  = 'Online';
        } else {
            $paymentMode  = 'Manually/Offline';
        }
    } ?>

    <div class="row" style="padding:5px 0px;">
        <div class="col-md-12" style="padding:0px;">

            <div class="col-md-9" align="right">
                <form method="POST" action="pdfdownload2.php">
                    <input type="hidden" name="action" value="vendpmtdtl">
                    <input type="hidden" name="pmtid" value="<?php echo $pmtid; ?>">
                    <input type="hidden" name="usrtype" value="<?php echo $usrtype; ?>">
                    <button type="submit" class="btn btn-primary" style="font-weight:600">PDF Download</button>
                </form>
            </div>
            <div class="col-md-2" align="right">
                <form method="POST" action="excelexport.php">
                    <input type="hidden" name="action" value="vendpmtdtl">
                    <input type="hidden" name="pmtid" value="<?php echo $pmtid; ?>">
                    <input type="hidden" name="usrtype" value="<?php echo $usrtype; ?>">
                    <button type="submit" class="btn btn-warning" style="font-weight:600">Export to Excel</button>
                </form>
            </div>
            <div class="col-md-1" align="right" style="padding-left:0px;">
                <button onclick="printit()" class="btn btn-primary" style="font-weight:600">Print</button>
            </div>
        </div>
    </div>

    <div class="panel panel-success" style="margin-bottom:10px;" id="divtoprint">
        <div class="panel-body" style="padding:5px;">
            <table width="100%" class="table table-bordered" style="margin-bottom:2px;">
                <tr>
                    <td colspan="2" class="bg-danger"><strong>Payment Assignment Details</strong></td>
                </tr>
                <tr>
                    <td>
                        <strong>Reference No : </strong><?php echo $reference; ?><br>
                        <strong>PR No : </strong><?php echo $preqnum; ?><br>
                        <strong>Transaction Type : </strong><?php echo $transac_type; ?><br>
                        <strong>Transaction Amount : </strong><?php echo $transac_amt; ?><br>
                        <strong>Transaction Date : </strong><?php echo $transac_dt; ?><br>
                        <strong class="text-danger">Payment Mode : <?php echo $paymentMode; ?><br> </strong>
                        <strong>Description : </strong><?php echo $dscrptn; ?><br>
                        <strong>Bank Name : </strong><?php echo $accnm; ?><br>
                        <?php
                        if ($payment_mode == 'Online' || $payment_mode == 'online') { ?>
                            <strong>Payment By : </strong><?php echo $payment_by; ?><br>
                        <?php
                        } else { ?>
                            <strong>Statement Uploaded On : </strong><?php echo $upload_dt; ?><br>
                            <strong>Statement Uploaded By : </strong><?php echo $fullname; ?><br>
                        <?php
                        }
                        ?>
                    </td>
                    <td>
                        <strong>Organisation : </strong><?php echo $organisation; ?><br>
                        <strong><?php echo $user_type_name; ?> <?php if ($usrtype != 6) { ?>Name<?php } ?> : </strong><?php echo $user_name; ?><br>
                        <strong>Payee Name : </strong><?php echo $payee_name; ?><br>
                        <?php
                        if ($usrtype == 2) {
                            $user_type_name = "Vendor";
                            if ($trnscto == 'Others') {

                                $sqlget = mysqli_query($con, "SELECT a.pay_rqst_id,a.othrhd,a.particlr,a.proj_id,a.subproj_id FROM `fin_payment_entry_others` a WHERE a.payent_id = '$paymentEntId'");
                                $rowGet = mysqli_num_rows($sqlget);
                                $pay_rqst_id = '';
                                if ($rowGet > 0) {
                                    while ($fetchGet = mysqli_fetch_object($sqlget)) {
                                        $pay_rqst_id = $fetchGet->pay_rqst_id;
                                        $othrhd = $fetchGet->othrhd;
                                        $particlr = $fetchGet->particlr;
                                        $proj_id = $fetchGet->proj_id;
                                        $subproj_id = $fetchGet->subproj_id;

                                        if ($proj_id != '' && $proj_id != '0') {
                                            $pname = $db->shownamefromidAlt("pname", "prj_project", "id=$proj_id");
                                        } else {
                                            $pname = '<font color="red">Not Available</font>';
                                        }
                                        if ($subproj_id != '' && $subproj_id != '0') {
                                            $spname = $db->shownamefromidAlt("spname", "prj_subproject", "id=$subproj_id");
                                        } else {
                                            $spname = '<font color="red">Not Available</font>';
                                        }

                                        if (($particlr != '' && $particlr != '0') && ($othrhd != '' && $othrhd != '0')) {
                                            $HeadGropup = $db->shownamefromidAlt('subtypenm', 'fin_grouping_subtype', "lnkwith !='Indivisual' AND lnkwith !='' AND id='$othrhd'");

                                            $sql = mysqli_query($con, "SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$othrhd'");

                                            $col_nm = 'NA..';
                                            if ($sql && mysqli_num_rows($sql) > 0) {
                                                $res = mysqli_fetch_object($sql);
                                                $lnkwith = $res->lnkwith;
                                                $col_nm = $res->col_nm;

                                                if (!empty($col_nm) && ($lnkwith != 'Individual' || $lnkwith != '')) {
                                                    $allowedHeads = [1, 2, 3, 10, 38, 65, 66, 67, 78];
                                                    $where = in_array($othrhd, $allowedHeads) ? "" : " AND  group_subtype='$othrhd' ";

                                                    $qury = mysqli_query($con, "SELECT `id`, `$col_nm` FROM `$lnkwith` WHERE id ='$particlr'  $where");

                                                    if ($qury) {
                                                        while ($row = mysqli_fetch_object($qury)) {
                                                            $HeadName = $row->$col_nm;
                                                        }
                                                    } else {
                                                        $HeadName = 'Error..';
                                                    }
                                                } else {
                                                    $HeadName = '<font color="red">Not Available</font>';
                                                }
                                            } else {
                                                $HeadName = 'Invalid Other Head';
                                            }
                                        } else {
                                            $HeadGropup = '<font color="red">Not Available</font>';
                                            $HeadName = '<font color="red">Not Available</font>';
                                        }
                                    }
                                    echo "<strong>Project Name : </strong> $pname <br>";
                                    echo "<strong>Sub-project Name : </strong> $spname <br>";
                                    echo "<strong>Head Category : </strong> $HeadGropup <br>";
                                    echo "<strong>Head Name : </strong> $HeadName <br>";
                                } else {
                                    echo "<strong>Payment Details Not found o</strong>";
                                    // If hear payment details are not found then in Detials table data is not present Issue in payment Assign part contact them.
                                }
                            } else if ($trnscto == 'Vendor') {
                                $sqlget = mysqli_query($con, "SELECT pay_rqst_id,prjct_name,jobodr_num,subprjct_nm,pay_rqst_id,bmsnm,wrk_dscrptn FROM fin_payment_entry_vendor WHERE payent_id = '$paymentEntId'");
                                $rowGet = mysqli_num_rows($sqlget);
                                $pay_rqst_id = '';
                                if ($rowGet > 0) {
                                    while ($fetchGet = mysqli_fetch_object($sqlget)) {
                                        $pay_rqst_id = $fetchGet->pay_rqst_id;
                                        $prjct_name = $fetchGet->prjct_name;
                                        $jobodr_num = $fetchGet->jobodr_num;
                                        $subprjct_nm = $fetchGet->subprjct_nm;
                                        $pay_rqst_id = $fetchGet->pay_rqst_id;
                                        $bmsnmId = $fetchGet->bmsnm;
                                        $wrk_dscrptn = $fetchGet->wrk_dscrptn;
                                        if ($prjct_name != '' && $prjct_name != '0') {
                                            $pname = $db->shownamefromidAlt("pname", "prj_project", "id=$prjct_name");
                                        } else {
                                            $pname = '<font color="red">Not Available</font>';
                                        }
                                        if ($subprjct_nm != '' && $subprjct_nm != '0') {
                                            $spname = $db->shownamefromidAlt("spname", "prj_subproject", "id=$subprjct_nm");
                                        } else {
                                            $spname = '<font color="red">Not Available</font>';
                                        }
                                        if ($jobodr_num != '' && $jobodr_num != '0') {
                                            $JONo = 'JO - ' . $jobodr_num;
                                        } else {
                                            $JONo = '<font color="red">Not Available</font>';
                                        }
                                        if ($bmsnmId != '' && $bmsnmId != '0') {
                                            $job_type = $db->shownamefromidAlt("joborder_type", "prj_joborder_req", "jon=$jobodr_num");

                                            if ($joborder_type == 1 || $joborder_type == 4 || $joborder_type == 5 || $joborder_type == 7) {
                                                $tablename = 'prj_sub_bms';
                                            } else {
                                                $tablename = 'prj_sub_bms_rate';
                                            }

                                            $bmsnmqr = mysqli_query($con, "SELECT sub_bms FROM `" . $tablename . "` WHERE `id`='$bmsnmId'");
                                            $rowcount = mysqli_num_rows($bmsnmqr);
                                            if ($rowcount > 0 && isset($bmsnmqr)) {
                                                $bmsnm = mysqli_fetch_object($bmsnmqr);

                                                if ($bmsnm->sub_bms != '') {
                                                    $bmsNm =  $bmsnm->sub_bms;
                                                } else {
                                                    $bmsNm =  "Name Not Available";
                                                }
                                            }
                                        } else {
                                            $bmsNm = '<font color="red">Not Available</font>';
                                        }
                                        if ($wrk_dscrptn == '') {
                                            $wrk_dscrptn = '<font color="red">Not Available</font>';
                                        }
                                    }

                                    echo "<strong>Project Name : </strong> $pname <br>";
                                    echo "<strong>Sub-project Name : </strong> $spname <br>";
                                    echo "<strong>Job Order Number : </strong> $JONo <br>";
                                    echo "<strong>BMS Name : </strong> $bmsNm <br>";
                                    echo "<strong>Work Description : </strong> $wrk_dscrptn <br>";
                                } else {
                                    echo "<strong>Payment Details Not found v</strong>";
                                    // If hear payment details are not found then in Detials table data is not present Issue in payment Assign part contact them.
                                }
                            }
                        }
                        ?>

                    </td>
                </tr>

                <tr class="bg-primary">
                    <td colspan="2"><strong>Payment Request Details</strong></td>
                </tr>

                <?php
                if ($trnscto == 'Others') { ?>
                    <tr>
                        <?php
                        if (!empty($preqnum) || !empty($pay_rqst_id)) {
                            $query = "SELECT a.payreq_id,a.oreqnum,a.othrhead,a.prjid,a.subprj_id,a.prtclr,a.reqst_amt,b.organisation_id,b.payreq_dt,b.payreq_status FROM `fin_payment_request_others` a INNER JOIN fin_all_pay_request b ON (a.payreq_id = b.pay_request_id ) WHERE  (a.oreqnum = '$preqnum' OR a.payreq_id = '$pay_rqst_id') AND b.payreq_status='1'";

                            $sqlgetr = mysqli_query($con, $query);

                            if (mysqli_num_rows($sqlgetr) > 0) {
                                while ($fetchData = mysqli_fetch_assoc($sqlgetr)) {
                                    $pay_request_id = $fetchData['payreq_id'];
                                    $organisation_id = $fetchData['organisation_id'];
                                    $pr_num1 = $fetchData['oreqnum'];
                                    $payreq_dt1 = $fetchData['payreq_dt'];

                                    $payreq_status = $fetchData['payreq_status'];
                                    $payreq_amt = $fetchData['reqst_amt'];
                                    $prjnm = $fetchData['prjid'];
                                    $subprjid = $fetchData['subprj_id'];

                                    $othrhead = $fetchData['othrhead'];
                                    $prtclr = $fetchData['prtclr'];


                                    $orgName = (!empty($organisation_id) && $organisation_id != '0')
                                        ? $db->shownamefromidAlt('organisation', 'prj_organisation', "id=$organisation_id")
                                        : '<font color="red">Not Available</font>';

                                    $prjNm = (!empty($prjnm) && $prjnm != '0')
                                        ? $db->shownamefromidAlt('pname', 'prj_project', "id=$prjnm")
                                        : '<font color="red">Not Available</font>';

                                    $spjName = (!empty($subprjid) && $subprjid != '0')
                                        ? $db->shownamefromidAlt('pname', 'prj_project', "id=$subprjid")
                                        : '<font color="red">Not Available</font>';

                                    if (($prtclr != '' && $prtclr != '0') && ($othrhead != '' && $othrhead != '0')) {
                                        $HeadGropup = $db->shownamefromidAlt('subtypenm', 'fin_grouping_subtype', "lnkwith !='Indivisual' AND lnkwith !='' AND id='$othrhead'");

                                        $sql = mysqli_query($con, "SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$othrhead'");

                                        $col_nm = 'NA..';
                                        if ($sql && mysqli_num_rows($sql) > 0) {
                                            $res = mysqli_fetch_object($sql);
                                            $lnkwith = $res->lnkwith;
                                            $col_nm = $res->col_nm;

                                            if (!empty($col_nm) && ($lnkwith != 'Individual' || $lnkwith != '')) {
                                                $allowedHeads = [1, 2, 3, 10, 38, 65, 66, 67, 78];
                                                $where = in_array($othrhead, $allowedHeads) ? "" : " AND  group_subtype='$othrhd' ";

                                                $qury = mysqli_query($con, "SELECT `id`, `$col_nm` FROM `$lnkwith` WHERE id ='$prtclr'  $where");

                                                if ($qury) {
                                                    while ($row = mysqli_fetch_object($qury)) {
                                                        $HeadName = $row->$col_nm;
                                                    }
                                                } else {
                                                    $HeadName = 'Error..';
                                                }
                                            } else {
                                                $HeadName = '<font color="red">Not Available</font>';
                                            }
                                        } else {
                                            $HeadName = 'Invalid Other Head';
                                        }
                                    } else {
                                        $HeadGropup = '<font color="red">Not Available</font>';
                                        $HeadName = '<font color="red">Not Available</font>';
                                    } ?>
                                    <td>
                                        <strong>Request Number:</strong> <?php echo $pr_num1; ?><br>
                                        <strong>Request Date:</strong> <?php echo $payreq_dt1; ?><br>
                                        <strong>Organisation:</strong> <?php echo $orgName; ?><br>
                                        <strong>Project:</strong> <?php echo $prjNm; ?><br>
                                        <strong>Sub-project:</strong> <?php echo $spjName; ?><br>
                                    </td>
                                    <td>
                                        <strong>Head Group Name:</strong> <?php echo $HeadGropup; ?><br>
                                        <strong>Category Name:</strong> <?php echo $HeadName; ?><br>

                                        <strong>Request Amount:</strong> <?php echo $payreq_amt; ?><br>
                                        <strong class="text-primary">Request Status:</strong>
                                        <?php
                                        if ($payreq_status == '1') {
                                            echo 'Approved';
                                        } elseif ($payreq_status == '0' || $payreq_status == '2') {
                                            echo 'Pending';
                                        } elseif ($payreq_status == '6') {
                                            echo 'Rejected';
                                        } elseif ($payreq_status == '3') {
                                            echo 'Rechecked';
                                        } elseif ($payreq_status == '4') {
                                            echo 'Hold';
                                        } else {
                                            echo 'Unknown';
                                        }
                                        ?><br>

                                    </td>
                        <?php
                                }
                            } else {
                                echo "<td colspan='2' class='text-center'>Request Details Not Available</td>";
                            }
                        } else {
                            echo "<td colspan='2' class='text-center text-danger'>Pyament Assignemnt RequestRequest Number Not Available</td>";
                        }
                        ?>
                    </tr>

                <?php } else if ($trnscto == 'Vendor') { ?>
                    <tr>
                        <?php
                        if (!empty($preqnum) || !empty($pay_rqst_id)) {
                            $query = "SELECT a.pay_request_id, a.organisation_id, a.pr_num, a.payreq_dt, 
                            b.vendornm, b.prjnm, b.jobodrnum, a.payreq_status,c.subprjid, c.bmsid, c.work_desc, a.payreq_amt  FROM fin_all_pay_request a INNER JOIN fin_payment_request_vendor b ON a.pay_request_id = b.payreq_id INNER JOIN fin_payment_request_vendor_subprj c ON a.pay_request_id = c.payreqid AND b.id = c.vndr_req_id WHERE  (a.pr_num = '$preqnum' OR a.pay_request_id = '$pay_rqst_id') AND a.payreq_status='1'";

                            $sqlgetr = mysqli_query($con, $query);

                            if (mysqli_num_rows($sqlgetr) > 0) {
                                while ($fetchData = mysqli_fetch_assoc($sqlgetr)) {
                                    $pay_request_id = $fetchData['pay_request_id'];
                                    $organisation_id = $fetchData['organisation_id'];
                                    $pr_num1 = $fetchData['pr_num'];
                                    $payreq_dt1 = $fetchData['payreq_dt'];
                                    $vendornm = $fetchData['vendornm'];
                                    $prjnm = $fetchData['prjnm'];
                                    $jobodrnum = $fetchData['jobodrnum'];
                                    $subprjid = $fetchData['subprjid'];
                                    $bmsid = $fetchData['bmsid'];
                                    $work_desc1 = $fetchData['work_desc'] ?: '<font color="red">Not Available</font>';
                                    $payreq_amt = $fetchData['payreq_amt'];
                                    $payreq_status = $fetchData['payreq_status'];

                                    // Fetch organisation name
                                    $orgName = (!empty($organisation_id) && $organisation_id != '0')
                                        ? $db->shownamefromidAlt('organisation', 'prj_organisation', "id=$organisation_id")
                                        : '<font color="red">Not Available</font>';

                                    // Fetch vendor name
                                    $vendornmNm = (!empty($vendornm) && $vendornm != '0')
                                        ? $db->shownamefromidAlt('vendor_name', 'prj_vendor', "id=$vendornm")
                                        : '<font color="red">Not Available</font>';

                                    // Fetch project name
                                    $prjNm = (!empty($prjnm) && $prjnm != '0')
                                        ? $db->shownamefromidAlt('pname', 'prj_project', "id=$prjnm")
                                        : '<font color="red">Not Available</font>';

                                    // Fetch sub-project name
                                    $spjName = (!empty($subprjid) && $subprjid != '0') ? $db->shownamefromidAlt('spname', 'prj_subproject', "id=$subprjid") : '<font color="red">Not Available</font>';

                                    // Fetch job order number
                                    $JONo1 = (!empty($jobodrnum) && $jobodrnum != '0') ?  $JONo : '<font color="red">Not Available</font>';

                                    // Fetch BMS name
                                    $bmsNm1 = '<font color="red">Not Available</font>';
                                    if (!empty($bmsid) && $bmsid != '0') {
                                        $job_type = $db->shownamefromidAlt("joborder_type", "prj_joborder_req", "jon=$jobodrnum");
                                        $tablename = in_array($job_type, [1, 4, 5, 7]) ? 'prj_sub_bms' : 'prj_sub_bms_rate';

                                        $bmsnmqr = mysqli_query($con, "SELECT sub_bms FROM `$tablename` WHERE id='$bmsid'");
                                        if ($bmsnmqr && ($bmsnm = mysqli_fetch_assoc($bmsnmqr))) {
                                            $bmsNm1 = !empty($bmsnm['sub_bms']) ? $bmsnm['sub_bms'] : 'Name Not Available';
                                        }
                                    } ?>
                                    <td>
                                        <strong>Request Number:</strong> <?php echo $pr_num1; ?><br>
                                        <strong>Request Date:</strong> <?php echo $payreq_dt1; ?><br>
                                        <strong>Organisation:</strong> <?php echo $orgName; ?><br>
                                        <strong>Project:</strong> <?php echo $prjNm; ?><br>
                                        <strong>Sub-project:</strong> <?php echo $spjName; ?><br>
                                    </td>
                                    <td>
                                        <strong>Vendor Name:</strong> <?php echo $vendornmNm; ?><br>
                                        <strong>Job Order Number:</strong> <?php echo $JONo1; ?><br>
                                        <strong>BMS Name:</strong> <?php echo $bmsNm1; ?><br>
                                        <strong>Work Description:</strong> <?php echo $work_desc1; ?><br>
                                        <strong>Request Amount:</strong> <?php echo $payreq_amt; ?><br>
                                        <strong class="text-primary">Request Status:</strong>
                                        <?php
                                        if ($payreq_status == '1') {
                                            echo 'Approved';
                                        } elseif ($payreq_status == '0' || $payreq_status == '2') {
                                            echo 'Pending';
                                        } elseif ($payreq_status == '6') {
                                            echo 'Rejected';
                                        } elseif ($payreq_status == '3') {
                                            echo 'Rechecked';
                                        } elseif ($payreq_status == '4') {
                                            echo 'Hold';
                                        } else {
                                            echo 'Unknown';
                                        }
                                        ?><br>

                                    </td>
                        <?php
                                }
                            } else {
                                echo "<td colspan='2' class='text-center'>Request Details Not Available</td>";
                            }
                        } else {
                            echo "<td colspan='2' class='text-center text-danger'>Pyament Assignemnt Request Number Not Available</td>";
                        }
                        ?>
                    </tr>
                <?php } ?>

            </table>
        </div>
    </div>
    <script type="text/javascript">
        function printit() {
            var divToPrint = document.getElementById('divtoprint');
            var newWin = window.open('', 'Print-Window');
            newWin.document.open();
            newWin.document.write('<html><head></head><style>table, td, th{border: 1px solid black;border-collapse: collapse;padding:5px;font-size:12px;} .noprint{display:none;} .alright{text-align: right;}</style><body onload="window.print()">' + divToPrint.innerHTML + '</body></html>');
            newWin.document.close();
            setTimeout(function() {
                newWin.close();
            }, 10);
        }
    </script>
<?php
} else if ($action == "vendAdjDtls") {
    $adjid = $_REQUEST['adjid'];
    $usrtype = $_REQUEST['usrtype']; //2:vendor
    if ($usrtype == 1) $user_type_name = "Supplier";
    else if ($usrtype == 2) $user_type_name = "Vendor";
    else if ($usrtype == 3) $user_type_name = "Transporter";
    else if ($usrtype == 4) $user_type_name = "Employee";
    else if ($usrtype == 11) $user_type_name = "Customer";

    $creditqry = $db->getRecordsfromDatabase("*", "adjustment_entry_details", "adj_id=$adjid", "", "");
    $crednoteqry = $db->getRecordsfromDatabase("*", "adjustment_entry", "id=$adjid", "", "");
    $credcnt = $creditqry->num_rows;

    if ($credcnt > 0) {
        while ($crenoterec = $crednoteqry->fetch_assoc()) {
            $adj_no = $crenoterec['adj_no'];
            if ($adj_no == "") $cnno = "XXXXXXXXXXXX";
            else $cnno = $adj_no;
            $enterby = $crenoterec['enterby'];
            $org_id = $crenoterec['org_id'];
            $organisation = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$org_id");
            $status = $crenoterec['status'];
            $entry_date = $crenoterec['entry_date'];
            $format_entry_date = date("d M Y", strtotime($entry_date));
            if ($status == 1) {
                $stname = "Approved";
                $ststyle = "success";
            } else if ($status == 0) {
                $stname = "! Pending";
                $ststyle = "warning";
            }
        }
    } ?>

    <div class="row" style="padding:5px 0px;">
        <div class="col-md-12" style="padding:0px;">
            <div class="col-md-9" align="right">
                <form method="POST" action="pdfdownload.php">
                    <input type="hidden" name="action" value="vendadjdtl">
                    <input type="hidden" name="adjid" value="<?= $adjid ?>">
                    <!-- <input type="hidden" name="dispatchid" value="<?= $dispatchid ?>"> -->
                    <button type="submit" class="btn btn-primary" style="font-weight:600">PDF Download</button>
                </form>
            </div>
            <div class="col-md-2" align="right">
                <form method="POST" action="excelexport.php">
                    <input type="hidden" name="action" value="vendadjdtl">
                    <input type="hidden" name="adjid" value="<?= $adjid ?>">
                    <!-- <input type="hidden" name="dispatchid" value="<?= $dispatchid ?>"> -->
                    <button type="submit" class="btn btn-warning" style="font-weight:600">Export to Excel</button>
                </form>
            </div>
            <div class="col-md-1" align="right" style="padding-left:0px;">
                <button onclick="printit()" class="btn btn-primary" style="font-weight:600">Print</button>
            </div>
        </div>
    </div>

    <div class="panel panel-success" style="margin-bottom:10px;" id="divtoprint">
        <!-- <div class="panel-heading"><strong>Credit Note Details</div> -->
        <div class="panel-body" style="padding:5px;">
            <table width="100%" class="table table-bordered" style="margin-bottom:2px;">
                <tr>
                    <td colspan="2"><strong>Adjustment Entry Details</strong></td>
                </tr>
                <tr>
                    <td>
                        <strong>Ref No : </strong><?= $cnno ?><br>
                        <strong>Entry Date : </strong><?= $format_entry_date ?><br>
                        <strong>Entered By : </strong><?= $enterby ?><br>
                    </td>
                    <td>
                        <strong>Organisation : </strong><?= $organisation ?><br>
                    </td>
                </tr>
            </table>
            <table width="100%" class="table table-bordered" style="margin-bottom:2px;">
                <thead>
                    <tr class="success">
                        <th width="5%" align="center">S/N</th>
                        <th width="45%">Name</th>
                        <th width="30%">Head</th>
                        <th width="10%" class="alright">Debit</th>
                        <th width="10%" class="alright">Credit</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sl = 0;
                    $tot_dbt = 0;
                    $tot_cdt = 0;

                    if ($credcnt > 0) {
                        //$tot_amnt=0;
                        while ($creditrec = $creditqry->fetch_assoc()) {
                            //$id=$creditrec['id'];
                            $inv_typ = $creditrec['inv_typ'];
                            $nm = $creditrec['nm'];
                            $tot_dbt += $dbt = $creditrec['dbt'];
                            $tot_cdt += $crdt = $creditrec['crdt'];
                            //echo"<br>inv_typ=".$inv_typ;
                            $subtypeqry = $db->getRecordsfromDatabase("subtypenm,lnkwith,col_nm", "fin_grouping_subtype", "id=$inv_typ", "", "");
                            while ($subtyperec = $subtypeqry->fetch_assoc()) {
                                $subtypenm = $subtyperec['subtypenm'];
                                $subtypenm = ucwords(strtolower($subtypenm));
                                $lnkwith = $subtyperec['lnkwith'];
                                $col_nm = $subtyperec['col_nm'];
                            }

                            if ($col_nm != '' && $lnkwith != '') {
                                $user_name = $db->shownamefromidAlt($col_nm, $lnkwith, "id=$nm");
                                $user_name = ucwords(strtolower($user_name));
                            } else {
                                $user_name = '';
                            }


                            //$tot_amnt+=$amount=$creditrec['amount'];
                            $dbt = number_format((float)$dbt, 2, '.', '');
                            $crdt = number_format((float)$crdt, 2, '.', '');
                            $sl++; ?>
                            <tr>
                                <td><?= $sl ?></td>
                                <td><?= $user_name ?></td>
                                <td><?= $subtypenm ?></td>
                                <td class="alright">&#8377;<?= $dbt ?></td>
                                <td class="alright">&#8377;<?= $crdt ?></td>
                            </tr>
                        <?php
                        }
                        //$tot_gst=$tot_igst+$tot_cgst+$tot_sgst;
                        $tot_dbt = number_format((float)$tot_dbt, 2, '.', '');
                        $tot_cdt = number_format((float)$tot_cdt, 2, '.', '');
                        ?>
                        <tr>
                            <td colspan="3" class="alright"><strong>Total</strong></td>
                            <td class="alright"><strong>&#8377;<?= $tot_dbt ?></strong></td>
                            <td class="alright"><strong>&#8377;<?= $tot_cdt ?></strong></td>
                        </tr>
                        <tr class="noprint">
                            <td colspan="5">
                                <div class="alert alert-<?= $ststyle ?>" align="center" style="padding:5px !important;font-size: 12px;margin-bottom:0;">
                                    <strong><?= $stname ?></strong>
                                </div>
                            </td>
                        </tr>
                    <?php } else { ?>
                        <tr>
                            <td colspan="5" align="center">
                                <strong style="color:red;">! No Record Found</strong>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
            <?php
            $checkHistory  = $db->noofRecordcheck('id', 'adjustment_actn_history', "adj_id=$adjid");
            if ($checkHistory != 0) { ?>
                <div class="panel panel-default" style="margin-bottom: 10px !important;">
                    <div class="panel-heading" style="background-color: #e1e0d1;">
                        <h5 class="p-0 m-0">Action History</h5>
                    </div>
                    <div class="panel-body p-1">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0 table-responsive">
                            <table class="table table-striped table-hover table-bordered" style="margin-bottom: 0px;">
                                <thead>
                                    <tr style="background-color: gainsboro;">
                                        <th class="text-center align-middle">Status</th>
                                        <th class="text-center align-middle">By</th>
                                        <th class="text-center align-middle">Message/ Instruction</th>
                                        <th class="text-center align-middle">Date</th>
                                        <th class="text-center align-middle">Time</th>
                                        <th class="text-center align-middle">IP Address</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $getbmsqr = mysqli_query($con, "SELECT b.*, a.fullname FROM adjustment_actn_history b LEFT JOIN mstr_emp a ON a.id=b.CreatedBy WHERE b.adj_id=$adjid");
                                    while ($fthbms = mysqli_fetch_object($getbmsqr)) {
                                        $remark = $fthbms->remark;
                                        $fullname = $fthbms->fullname;
                                        $descp = $fthbms->descp;
                                        $appv_ips = $fthbms->ip_address;
                                        $statusAk = $fthbms->status;
                                        $cret_date = date($SiteDateFrmt, strtotime($fthbms->createdDt));
                                        $cret_time = date("H:i a", strtotime($fthbms->createdDt));
                                        $SpStatusFun  = $db->getStsandStsdtlsStyle($statusAk);
                                        $detststyle = $SpStatusFun['detststyle'];
                                    ?>
                                        <tr>
                                            <td class="text-center align-middle <?php echo $detststyle; ?>"><?php echo $remark; ?></td>
                                            <td class="text-center align-middle"><?php echo $fullname; ?></td>
                                            <td class="text-center align-middle"><?php echo $descp; ?></td>
                                            <td class="text-center align-middle"><?php echo $cret_date; ?></td>
                                            <td class="text-center align-middle"><?php echo $cret_time; ?></td>
                                            <td class="text-center align-middle"><?php echo $appv_ips; ?></td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            <?php
            } else {
                $result3 = mysqli_query($con, "SELECT descp,approved_by,approval_desc,approval_date,in_app_date,in_app_desc,in_app_by FROM adjustment_entry WHERE id='$adjid'");
                while ($fetchp3 = mysqli_fetch_object($result3)) {

                    $Raiserdescp = $fetchp3->descp;
                    $approved_by = $fetchp3->approved_by;
                    $approval_desc = $fetchp3->approval_desc;
                    $approval_date = $fetchp3->approval_date;
                    $fullname = $db->shownamefromidAlt('fullname', 'mstr_emp', "id= $approved_by");
                    if ($status == 0) $status_name = "<strong style='color:orange;'>Pending</strong>";
                    else if ($status == 2) {
                        $status_name = "<strong style='color:yellowgreen;'>Initially Approved</strong>";
                        $approval_desc = $fetchp3->in_app_desc;
                        $fullname = $db->shownamefromidAlt('fullname', 'mstr_emp', "id= $fetchp3->in_app_by");
                        $approval_date = $fetchp3->in_app_date;
                    } else if ($status == 1) {
                        $status_name = "<strong style='color:green;'>Approved</strong>";
                        //$status_name="<strong style='color:yellowgreen;'>Initially Approved</strong>";
                        $in_approval_desc = $fetchp3->in_app_desc;
                        $in_fullname = $db->shownamefromidAlt('fullname', 'mstr_emp', "id= $fetchp3->in_app_by");
                        $in_approval_date = $fetchp3->in_app_date;
                    } else if ($status == 6) {
                        $status_name = "<strong style='color:red;'>Cancelled</strong>";
                        if ($fetchp3->approved_by == '' || $fetchp3->approved_by == NULL) {
                            $approval_desc = $fetchp3->in_app_desc;
                            $fullname = $db->shownamefromidAlt('fullname', 'mstr_emp', "id= $fetchp3->in_app_by");
                            $approval_date = $fetchp3->in_app_date;
                        }
                    }
                } ?>
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12">
                                <div class="form-group">
                                    <strong>Creator Description : <?= $in_fullname ?> on <?= $Raiserdescp ?></strong>.
                                </div>
                            </div>
                            <?php
                            if ($status == 1) { ?>
                                <div class="col-lg-12 col-md-12 col-sm-12">
                                    <div class="form-group">
                                        <label for="dtt">Initial Approval Description : </label>
                                        <?= $in_approval_desc ?>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12">
                                    <div class="form-group">
                                        <strong>Initially Approved By <?= $in_fullname ?> on <?= $in_approval_date ?></strong>.
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12">
                                    <div class="form-group">
                                        <label for="dtt">Approval Description : </label>
                                        <?= $approval_desc ?>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12">
                                    <div class="form-group">
                                        <strong>Approved By <?= $fullname ?> on <?= $approval_date ?></strong>.
                                    </div>
                                </div>
                            <?php } else if ($status == 2) { ?>
                                <div class="col-lg-12 col-md-12 col-sm-12">
                                    <div class="form-group">
                                        <label for="dtt">Initial Approval Description : </label>
                                        <?= $approval_desc ?>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12">
                                    <div class="form-group">
                                        <strong>Initially Approved By <?= $fullname ?> on <?= $approval_date ?></strong>.
                                    </div>
                                </div>
                            <?php } else if ($status == 6) { ?>
                                <div class="col-lg-12 col-md-12 col-sm-12">
                                    <div class="form-group">
                                        <label for="dtt">Cancel Description : </label>
                                        <?= $approval_desc ?>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12">
                                    <div class="form-group">
                                        <strong>Cancelled By <?= $fullname ?> on <?= $approval_date ?></strong>.
                                    </div>
                                </div>
                            <?php }
                            ?>
                        </div>
                    </div>
                </div>
            <?php
            } ?>
        </div>
    </div>
    <script type="text/javascript">
        function printit() {
            var divToPrint = document.getElementById('divtoprint');
            var newWin = window.open('', 'Print-Window');
            newWin.document.open();
            newWin.document.write('<html><head></head><style>table, td, th{border: 1px solid black;border-collapse: collapse;padding:5px;font-size:12px;} .noprint{display:none;} .alright{text-align: right;}</style><body onload="window.print()">' + divToPrint.innerHTML + '</body></html>');
            newWin.document.close();
            setTimeout(function() {
                newWin.close();
            }, 10);
        }
    </script>
<?php
}
if ($action == "trnsprtroptions") { // 09-04-2025 #change Sreedhar
    $custqry = mysqli_query($con, "SELECT   x.id AS trnsId, x.transport_name, x.pan, IFNULL(y.sname, 'NA') AS state_name, x.tport_status FROM prj_transport x   LEFT JOIN prj_state y ON x.bilstate = y.id   ORDER BY x.transport_name ASC ") or die(mysqli_error($con)); ?>

    <select name="custid" id="custid" class="form-control select2" onchange="userfilter()">
        <option value="">Select Transporter</option>
        <?php
        while ($custrec = mysqli_fetch_assoc($custqry)) {
            $id = $custrec['trnsId'];
            $transport_name = ucwords(strtolower($custrec['transport_name']));
            $pan = strtoupper($custrec['pan']);
            $state_name = ucwords(strtolower($custrec['state_name']));
            $status = $custrec['tport_status'];

            if ($status == 1) {
                // $status_text = "<span style='color:blue;'>[Active/Verified]</span>";
                $status_text = "";
            } else {
                $status_text = "-<span style='color:red;'>[Inactive / Not Verified]</span>";
            }

            $display_text = "$transport_name ($pan), $state_name $status_text";
            $sell = ($custid == $id) ? "selected" : "";
        ?>
            <option value="<?= $id ?>" <?= $sell ?>><?= $display_text ?></option>
        <?php } ?>
    </select>


    <script type="text/javascript">
        $(document).ready(function() {
            $('#custid').select2({
                escapeMarkup: function(markup) {
                    return markup; // Allow HTML rendering
                }
            });
        });
    </script>
<?php
} else if ($action == "translist4ledger") {     // sredhar updated part
    $orgns = $_REQUEST['orgns'];
    $fmdate = $_REQUEST['fdts'];
    $fdts = date("Y-m-d", strtotime($fmdate));
    $todate = $_REQUEST['tdts'];
    $tdts = date("Y-m-d", strtotime($todate));
    $us_type = $_REQUEST['us_type'];
    $custid = $_REQUEST['custid'];

    if (isset($custid) && $custid != "") {
        $idstmt = "AND a.transporter=$custid";
        $idstmt2 = "AND b.user_id=$custid";
        $idstmt3 = "AND a.expense_reasons_subgroup=$custid";
        $idstmt4 = "AND c.nm=$custid";
        $idstmt5 = "AND b.trnsprtrnm=$custid";
        $idstmt6 = "AND b.particlr=$custid";
        $idstmt7 = "AND a.seltypname=$custid";
        $idstmt66 = " AND b.payment_creditor = '$custid' ";
        $idstmt77 = " AND c.invoice_name = '$custid' ";
        $idstmt99 = " AND x.paymentLedgerTo_no = '$custid' ";
        $idstmt75 = " AND a.penalty_hldr_name = '$custid' ";
        $idstmt87 = " AND a.penalty_hldr_name = '$custid' ";
        $idstmt15 = " AND b.clientnm = '$custid' "; 
    } else {
        $idstmt = "";
        $idstmt2 = "";
        $idstmt3 = "";
        $idstmt4 = "";
        $idstmt5 = "";
        $idstmt6 = "";
        $idstmt7 = "";
        $idstmt77 = "";
        $idstmt66 = "";
        $idstmt99 = "";
        $idstmt75 = "";
        $idstmt87 = "";
        $idstmt15 = "";
    }

    if ($orgns == 1000) {
        $orgnname = "All";
        $orgstmt = "";
        $orgstmt1 = "";
        $orgstmt2 = "";
        $orgstmt3 = "";
        $orgstmt4 = "";
        $orgstmt5 = "";
        $orgstmt6 = "";
        $orgstmt7 = "";
        $orgstmt8 = "";
        $orgstmt9 = "";
        $orgstmt77 = "";
        $orgstmt99 = "";
        $orgstmt77 = "";
        $orgstmt66 = "";
        $orgstmt99 = "";
        $orgstmt75 = "";
        $orgstmt87 = "";
    } else {
        $orgstmt = "AND a.org=$orgns";
        $orgstmt1 = "AND a.org_id=$orgns";
        $orgstmt2 = "AND b.organisation=$orgns";
        $orgstmt3 = "AND b.org_id=$orgns";
        $orgstmt4 = "AND a.orgnsn=$orgns";
        $orgstmt5 = "AND a.orgnsn_name=$orgns";
        $orgstmt6 = "AND a.organisation=$orgns";
        $orgstmt7 = "AND c.organisation=$orgns";
        $orgstmt8 = "AND b.to_org_id=$orgns";
        $orgstmt9 = "AND a.orgn=$orgns";
        $orgstmt66 = " AND b.org_id=$orgns";
        $orgstmt77 = " AND b.organ_id= '$orgns'";
        $orgstmt99 = " AND x.orgId= '$orgns'";
        $orgstmt77 = " AND b.organ_id= '$orgns'";
        $orgstmt99 = " AND x.orgId= '$orgns'";
        $orgstmt75 = " AND a.organization_name= '$orgns'";
        $orgstmt87 = " AND a.organization_name= '$orgns'";
        $orgnname = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$orgns");
    }

    //==========details===============
    $ledgrres = mysqli_query($con, "SELECT *
                            FROM (
                            SELECT 3 AS usertype, 1 AS type, a.id, a.transporter AS userid, c.transport_name AS username, c.gstin, a.invno AS invoice_no, SUM(b.totalamnt) AS cr, NULL AS dr, a.userdate AS createddate
                            FROM transport_entry a
                            RIGHT JOIN transport_details b ON a.id = b.trans_inv_id
                            LEFT JOIN prj_transport c ON c.id = a.transporter
                            WHERE a.status = '1' AND c.tport_status = '1' $orgstmt $idstmt
                            GROUP BY a.id

                            UNION ALL
                            SELECT 3 AS usertype, 2 AS type, b.id, b.user_id, d.transport_name AS username, d.gstin, b.debit_note_no AS invoice_no, NULL AS cr, b.total_amt AS dr, b.return_date AS createddate
                            FROM debit_notes b
                            RIGHT JOIN debit_note_items c ON b.id = c.debitnote_id
                            LEFT JOIN prj_transport d ON d.id = b.user_id
                            WHERE b.user_type = 3 AND d.tport_status = '1' $orgstmt3 $idstmt2 AND b.status = 1
                            GROUP BY b.user_id

                            UNION ALL

                            SELECT 3 AS usertype, 3 AS type, b.id, a.expense_reasons_subgroup, d.transport_name AS username, d.gstin, b.ref_no AS invoice_no, NULL AS cr, a.amount AS dr, a.exp_dt AS createddate
                            FROM exp_journal_expenditure a
                            LEFT JOIN exp_journal_entry b ON a.journal_id = b.id
                            LEFT JOIN prj_transport d ON d.id = a.expense_reasons_subgroup
                            WHERE d.tport_status = '1' AND b.finl_aprvl = '1' AND a.expense_reasons = 3 $orgstmt2 $idstmt3

                            UNION ALL

                            SELECT 3 AS usertype, 5 AS type, a.id, c.nm, d.transport_name, d.gstin, a.adj_no AS invoice_no, NULL AS cr, c.dbt AS dr, a.entry_date AS createddate
                            FROM adjustment_entry a
                            LEFT JOIN adjustment_entry_details c ON c.adj_id = a.id
                            LEFT JOIN prj_transport d ON c.nm = d.id
                            WHERE a.status = 1 $orgstmt1 AND c.dc_typ = 1 AND c.inv_typ = 3 $idstmt4

                            UNION ALL

                            SELECT 3 AS usertype, 5 AS type, a.id, c.nm, d.transport_name, d.gstin, a.adj_no AS invoice_no, c.crdt AS cr, NULL AS dr, a.entry_date AS createddate
                            FROM adjustment_entry a
                            LEFT JOIN adjustment_entry_details c ON c.adj_id = a.id
                            LEFT JOIN prj_transport d ON c.nm = d.id
                            WHERE a.status = 1 $orgstmt1 AND c.dc_typ = 2 AND c.inv_typ = 3 $idstmt4

                            UNION ALL

                            SELECT 3 AS usertype, 6 AS type, a.id, b.trnsprtrnm, d.transport_name AS username, d.gstin, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate
                            FROM fin_payment_entry a
                            INNER JOIN fin_payment_entry_transporter b ON a.id = b.payent_id
                            INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
                            LEFT JOIN prj_transport d ON d.id = b.trnsprtrnm
                            WHERE a.pay_approval_stat = '2' AND d.tport_status = '1' $orgstmt5 $idstmt5 AND a.trnsc_type = 'Credit'

                            UNION ALL

                            SELECT 3 AS usertype, 6 AS type, a.id, b.trnsprtrnm, d.transport_name AS username, d.gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate
                            FROM fin_payment_entry a
                            INNER JOIN fin_payment_entry_transporter b ON a.id = b.payent_id
                            INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
                            LEFT JOIN prj_transport d ON d.id = b.trnsprtrnm
                            WHERE a.pay_approval_stat = '2' AND d.tport_status = '1' $orgstmt5 $idstmt5 AND a.trnsc_type = 'Debit'

                            UNION ALL

                            SELECT 3 AS usertype, 6 AS type, a.id, b.particlr, d.transport_name AS username, d.gstin, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate
                            FROM fin_payment_entry a
                            INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id
                            INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
                            LEFT JOIN prj_transport d ON d.id = b.particlr
                            WHERE a.pay_approval_stat = '2' AND d.tport_status = '1' $orgstmt5 $idstmt6 AND a.trnscto = 'Others' AND a.trnsc_type = 'Credit' AND b.othrhd = 3

                            UNION ALL

                            SELECT 3 AS usertype, 6 AS type, a.id, b.particlr, d.transport_name AS username, d.gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate
                            FROM fin_payment_entry a
                            INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id
                            INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
                            LEFT JOIN prj_transport d ON d.id = b.particlr
                            WHERE a.pay_approval_stat = '2' AND d.tport_status = '1' $orgstmt5 $idstmt6 AND a.trnscto = 'Others' AND a.trnsc_type = 'Debit' AND b.othrhd = 3

                            UNION ALL
                            (SELECT 3 AS usertype, 6 AS type, a.id, b.particlr, d.transport_name AS username, d.gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id LEFT JOIN prj_transport d ON d.id = b.clientnm  WHERE a.pay_approval_stat = '2' AND d.tport_status = '1' $orgstmt5 $idstmt15 AND a.trnsc_type = 'Credit' AND b.debtor_typ='3' )
                    
                            UNION ALL
                            (SELECT 3 AS usertype, 6 AS type, a.id, b.clientnm AS userid, d.vendor_name AS username, d.tin_no, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id  LEFT JOIN prj_transport d ON d.id = b.clientnm WHERE a.pay_approval_stat = '2' AND d.tport_status = '1' $orgstmt5 $idstmt15 AND a.trnsc_type = 'Debit' AND b.debtor_typ='3' )


                            UNION ALL
                            SELECT 3 AS usertype, 6 AS type, a.id, b.payment_creditor, d.transport_name AS username, d.gstin,
                                    a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate
                            FROM fin_payment_entry a
                            INNER JOIN fin_payment_entry_patty_cash b ON a.id = b.parent_id
                            INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
                            LEFT JOIN prj_transport d ON d.id = b.payment_creditor
                            WHERE a.pay_approval_stat = '2' AND d.tport_status = '1' $orgstmt5 $idstmt66 AND a.trnscto = 'Patty_Cash' AND a.trnsc_type = 'Credit' AND b.head_id IN ('3')

                            UNION ALL

                            SELECT 3 AS usertype, 6 AS type, a.id, b.payment_creditor, d.transport_name AS username, d.gstin,
                                    a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate
                            FROM fin_payment_entry a
                            INNER JOIN fin_payment_entry_patty_cash b ON a.id = b.parent_id
                            INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
                            LEFT JOIN prj_transport d ON d.id = b.payment_creditor
                            WHERE a.pay_approval_stat = '2' AND d.tport_status = '1' $orgstmt5 $idstmt66 AND a.trnscto = 'Patty_Cash' AND a.trnsc_type = 'Debit' AND b.head_id IN ('3')

                            UNION ALL

                            SELECT 3 AS usertype, 70 AS type, a.id, c.invoice_name AS userid, d.transport_name AS username, d.gstin,
                                    b.discount_req_no AS invoice_no, NULL AS cr, c.amount AS dr, a.created_on AS createddate
                            FROM fin_rxil_bankerupdate a
                            INNER JOIN fin_rxil_discounting b ON a.request_no = b.id
                            INNER JOIN fin_rxil_discounting_details c ON b.id = c.discounting_id
                            INNER JOIN prj_transport d ON d.id = c.invoice_name
                            WHERE a.status = '1' AND c.invoice_type = '3' $orgstmt77 $idstmt77

                            UNION ALL

                            SELECT 2 AS usertype, 90 AS type,x.id, x.paymentLedgerTo_no AS userid, d.transport_name AS username, d.gstin, x.reqNo AS invoice_no,NULL AS cr,x.reqAmount AS dr, DATE_FORMAT(x.createdDt, '%Y-%m-%d') AS createddate FROM `fin_direct_payments` x INNER JOIN prj_transport d ON (x.paymentLedgerTo_no= d.id) WHERE x.paymentLdrHdId='3' AND x.status='1' AND x.paymentType_code IN ('5') $orgstmt99 $idstmt99 

                            UNION ALL
    	                    (SELECT 3 AS usertype, 75 AS type, a.id, a.`penalty_hldr_name` AS userid, d.`transport_name` AS username, d.`gstin`, a.`request_no` AS invoice_no, NULL AS cr, a.total_pnlty_impse AS dr, DATE_FORMAT(a.created_on, '%Y-%m-%d') AS createddate FROM prj_penalty_dtls a INNER JOIN prj_transport d ON (a.penalty_hldr_name = d.id) WHERE a.party_name='3' AND a.status='1' $orgstmt75 $idstmt75 )

                            
		                    UNION ALL
		                    (SELECT 3 AS usertype, 87 AS type, f.`id`, a.`penalty_hldr_name` AS userid, d.`transport_name` AS username, d.`gstin`, f.`pnlty_rqst_no` AS invoice_no, f.wvoff_rqst_amnt AS cr, NULL AS dr, DATE_FORMAT(f.created_on, '%Y-%m-%d') AS createddate FROM prj_waveoff f INNER JOIN prj_penalty_dtls a ON f.pnlty_id = a.id AND a.party_name = '3' INNER JOIN prj_transport d ON a.penalty_hldr_name = d.id WHERE f.status='1' $orgstmt87 $idstmt87 )
                            
                            UNION ALL
                            SELECT 3 AS usertype, 7 AS type, a.id, a.seltypname, d.transport_name AS username, d.gstin, 'Opening Balance' AS invoice_no, CASE WHEN a.amt_type = 'Credit' THEN ABS(a.opnbalamt) ELSE NULL END AS cr, CASE WHEN a.amt_type = 'Debit' THEN ABS(a.opnbalamt) ELSE NULL END AS dr, opnbal_date AS createddate FROM fin_opening_balance a LEFT JOIN prj_transport d ON d.id = a.seltypname WHERE a.status = '1' AND d.tport_status = '1' $orgstmt4 $idstmt7 AND a.opnbalfor = 3 AND a.opnbal_date >= '$fdts'
                            ) results ORDER BY createddate ASC");

    $credcnt = mysqli_num_rows($ledgrres);

    $finreport = array();
    while ($ledgrrec = mysqli_fetch_assoc($ledgrres)) {
        $usertype = $ledgrrec['usertype'];
        $username = ucwords(strtolower(trim($ledgrrec['username'])));
        if ($username != "") $finreport[$username][] = $ledgrrec;
    }
    //echo"<br><pre>";print_r($finreport);echo"</pre>";
    ksort($finreport);

    //==========details===============
    ?>
    <div class="panel-body" id="custlist4ledgerdiv" style="padding: 5px;max-height:420px;overflow:auto;">
        <form id="cfr_frm" method="POST">
            <input type="hidden" id="from_date" name="from_date" value="<?= $fdts ?>">
            <input type="hidden" id="to_date" name="to_date" value="<?= $tdts ?>">
            <input type="hidden" id="orgns" name="orgns" value="<?= $orgns ?>">
            <input type="hidden" id="cust_id" name="cust_id">
        </form>

        <form method="POST" id="excelpdfrm2">
            <input type="hidden" name="action" value="userledgstmt">
            <input type="hidden" id="us_type" name="us_type" value="<?= $usertype ?>">
            <input type="hidden" id="organisation_id2" name="organisation_id" value="">
            <input type="hidden" id="frm_date2" name="frm_date" value="">
            <input type="hidden" id="t_date2" name="t_date" value="">
            <input type="hidden" id="c_id2" name="c_id" value="">
        </form>

        <table class="table table-hover table-bordered" id="mdfr" width="100%">
            <thead>
                <tr>
                    <td colspan="4" align="center">
                        <strong>Period : </strong><?= $fmdate ?> to <?= $todate ?>
                    </td>
                    <td colspan="4" align="center">
                        <strong>Organisation : </strong><?= $orgnname ?>
                    </td>
                </tr>
                <tr class="info">
                    <th style="text-align: center !important;">S/N</th>
                    <th style="text-align: center !important;">Name</th>
                    <th style="text-align: center !important;">Head</th>
                    <th style="text-align: center !important;">GSTIN</th>
                    <th style="text-align: center !important;">PAN</th>
                    <th style="text-align: right;">Opening Balance</th>
                    <th style="text-align: right;">Total Debit</th>
                    <th style="text-align: right;">Total Credit</th>
                    <th style="text-align: right;">Closing Balance</th>
                </tr>
            </thead>
            <tbody>
                <?php
                //=========common report==========
                $sl = 0;
                $all_obamnt = 0;
                $all_dramnt = 0;
                $all_cramnt = 0;
                $all_cbamnt = 0;
                $hdname = "Transporter";
                foreach ($finreport as $usrnm => $usrdtl) {
                    $usrid = $usrdtl[0]['userid'];
                    $sl++;
                    $tot_cr = 0;
                    $tot_db = 0;
                    if ($orgns == 1000) {
                        $opnbalamt = $db->shownamefromidAlt("opnbalamt", "fin_opening_balance", "seltypname=$usrid AND opnbalfor=$usertype AND opnbal_date<'$fdts'");
                    } else {
                        $opnbalamt = $db->shownamefromidAlt("opnbalamt", "fin_opening_balance", "seltypname=$usrid AND opnbalfor=$usertype AND orgnsn=$orgns AND opnbal_date<'$fdts'");
                    }
                    if ($opnbalamt == "") $opnbalamt = 0;
                    $opening_balamnt = $opnbalamt;
                    foreach ($usrdtl as $usrrec) {
                        //echo"<br>usrdtl=".$usrrec['id'];

                        //==========conditions============
                        $ledg = $usrrec;
                        $adjid = $ledg['id'];
                        $gstin = $ledg['gstin'];
                        //========for Adjustment entry========
                        if ($ledg['type'] == 5) {
                            if ($ledg['dr'] != NULL) {
                                $dbcnt = $db->shownamefromidAlt("count(id)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=1");
                                if ($dbcnt > 1) {
                                    $ledg['dr'] = $db->shownamefromidAlt("dbt", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=1 AND inv_typ=$usertype AND nm=$usrid");
                                }
                            } else if ($ledg['cr'] != NULL) {
                                $cdcnt = $db->shownamefromidAlt("count(id)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=2");
                                if ($cdcnt > 1) {
                                    $ledg['cr'] = $db->shownamefromidAlt("crdt", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=2 AND inv_typ=$usertype AND nm=$usrid");
                                }
                            }
                        }

                        $dr = $ledg['dr'];
                        $cr = $ledg['cr'];

                        //=============from to date specific============
                        if (strtotime($ledg['createddate']) >= strtotime($fdts) && strtotime($ledg['createddate']) <= strtotime($tdts)) {
                            $tot_db += $dr;
                            $tot_cr += $cr;
                        } else if (strtotime($ledg['createddate']) < strtotime($fdts)) {
                            $ledg['bal'] = $opening_balamnt + $cr - $dr;
                            $opening_balamnt = $ledg['bal'];
                        }
                        //=============from to date specific============
                        unset($ledg);
                        //==========conditions============
                    }

                    $closing_balance = $opening_balamnt + $tot_cr - $tot_db;
                    $all_obamnt += $opening_balamnt;
                    $all_dramnt += $tot_db;
                    $all_cramnt += $tot_cr;
                    $all_cbamnt += $closing_balance;
                    //$finsummary[$usrtyp][$usrid]['createddate']=$createddate;
                    $opening_balamnt = number_format((float)$opening_balamnt, 2, '.', '');
                    $tot_db = number_format((float)$tot_db, 2, '.', '');
                    $tot_cr = number_format((float)$tot_cr, 2, '.', '');
                    $closing_balance = number_format((float)$closing_balance, 2, '.', '');

                    // 09-04-2025 #change Sreedhar
                    $custqry = mysqli_query($con, "SELECT   x.id AS trnsId, x.transport_name,x.pan_attach, x.pan, IFNULL(y.sname, 'NA') AS state_name, x.tport_status FROM prj_transport x   LEFT JOIN prj_state y ON x.bilstate = y.id WHERE x.id='$usrid'  ORDER BY x.transport_name ASC ") or die(mysqli_error($con));
                    while ($custrec = mysqli_fetch_assoc($custqry)) {
                        $id = $custrec['trnsId'];
                        $transport_name = ucwords(strtolower($custrec['transport_name']));
                        $pan = strtoupper($custrec['pan']);
                        $state_name = ucwords(strtolower($custrec['state_name']));
                        $status = $custrec['tport_status'];
                        $pan_attach = $custrec['pan_attach'];
                        if (empty($pan)) $pan = 'Not Available';
                        if ($status == 1) {
                            // $status_text = "<span style='color:blue;'>[Active/Verified]</span>";
                            $status_text = "";
                        } else {
                            $status_text = "-<span style='color:red;'>[Inactive / Not Verified]</span>";
                        }

                        $display_text = "$transport_name ($pan), $state_name $status_text";
                    } ?>
                    <tr>
                        <td><?php echo $sl; ?></td>
                        <td><a onclick="showtransledger(<?php echo $usrid; ?>)" style="text-decoration: none;cursor: pointer;" data-toggle="modal" data-target="#myModal"><?php echo $display_text; ?></a></td>
                        <td><?= $hdname ?></td>
                        <td><?= $gstin ?></td>
                        <td align='center'>
                            <?php if (!empty($pan_attach)) { ?>
                                <a href="fileDownloader.php?action=PanDownload&file=<?php echo urlencode($pan_attach); ?>&pan=<?php echo urlencode($pan); ?>&loc=1" target="_blank">
                                    <i class="fa-solid fa-download"></i> <?php echo $pan; ?>
                                </a>
                            <?php } else {
                                echo '<p style="color:red">'.$pan.'</p>';
                            } ?>
                        </td>
                        <td align="right">&#8377;<?php echo $opening_balamnt; ?></td>
                        <td align="right">&#8377;<?php echo $tot_db; ?></td>
                        <td align="right">&#8377;<?php echo $tot_cr; ?></td>
                        <td align="right">&#8377;<?php echo $closing_balance; ?></td>
                    </tr>
                <?php
                }
                if ($credcnt > 0) {
                    $all_obamnt = number_format((float)$all_obamnt, 2, '.', '');
                    $all_dramnt = number_format((float)$all_dramnt, 2, '.', '');
                    $all_cramnt = number_format((float)$all_cramnt, 2, '.', '');
                    $all_cbamnt = number_format((float)$all_cbamnt, 2, '.', '');
                ?>
                    <tr>
                        <td colspan="5" align="right"><strong>TOTAL</strong></td>
                        <td align="right">&#8377;<strong><?php echo $all_obamnt; ?></strong></td>
                        <td align="right">&#8377;<strong><?php echo $all_dramnt; ?></strong></td>
                        <td align="right">&#8377;<strong><?php echo $all_cramnt; ?></strong></td>
                        <td align="right">&#8377;<strong><?php echo $all_cbamnt; ?></strong></td>
                    </tr>
                <?php
                } ?>
            </tbody>
        </table>
    </div>
<?php
} else if ($action == "transledgerstmt") {   // sreedhar update part
    $from_date = $_POST['from_date'];
    $to_date = $_POST['to_date'];
    $orgns = $_POST['orgns'];
    $cust_id = $_POST['cust_id'];

    $fmfd = date("d-m-Y", strtotime($from_date));
    $fmtd = date("d-m-Y", strtotime($to_date));
    $en_ledgdtls = $db->getTrnsprtrLedgerstatement($from_date, $to_date, $orgns, $cust_id);
    $ledgdtls = json_decode($en_ledgdtls, true);
    $fromdate = $ledgdtls['fromdate'];
    $todate = $ledgdtls['todate'];
    $organisation = $ledgdtls['organisation'];
    $companynm = $ledgdtls['companynm'];
    $ob = $ledgdtls['ob'];
    if (isset($ledgdtls['filter_ledg_array'])) {
        $filter_ledg_array = $ledgdtls['filter_ledg_array'];
    }
    //==============use function=========
    // 09-04-2025 #change Sreedhar
    $custqry = mysqli_query($con, "SELECT   x.id AS trnsId, x.transport_name, x.pan, IFNULL(y.sname, 'NA') AS state_name, x.tport_status FROM prj_transport x   LEFT JOIN prj_state y ON x.bilstate = y.id WHERE x.id='$cust_id'  ORDER BY x.transport_name ASC ") or die(mysqli_error($con));
    while ($custrec = mysqli_fetch_assoc($custqry)) {
        $id = $custrec['trnsId'];
        $transport_name = ucwords(strtolower($custrec['transport_name']));
        $pan = strtoupper($custrec['pan']);
        $state_name = ucwords(strtolower($custrec['state_name']));
        $status = $custrec['tport_status'];

        if ($status == 1) {
            $status_text = "";
        } else {
            $status_text = "-<span style='color:red;'>[Inactive / Not Verified]</span>";
        }

        $display_text = "$transport_name ($pan), $state_name $status_text";
    }
    ?>
    <div class="panel panel-info" style="margin-top: 10px;margin-bottom: 0px;">
        <div class="panel-heading">
            <div class="row">
                <div class="col-md-9">
                    <strong><?= ucwords(strtolower($companynm)) ?> LEDGER</strong>
                </div>
                <div class="col-md-1" align="right">
                    <button type="submit" class="btn btn-primary" style="font-weight:600" onclick="excelpdf2(1)">PDF</button>
                </div>
                <div class="col-md-1" align="right">
                    <button type="submit" class="btn btn-warning" style="font-weight:600" onclick="excelpdf2(2)">Excel</button>
                </div>

                <div class="col-md-1" align="right">
                    <button onclick="printlist('showledgerstmtdiv','Vendor Ledger Statement')" class="btn btn-primary" style="font-weight:600">Print</button>
                </div>
            </div>
        </div>
        <div class="panel-body" id="showledgerstmtdiv">

            <script type="text/javascript">
                function excelpdf2(optn) {
                    if (optn == 1) {
                        $("#excelpdfrm2").attr('action', 'pdfdownload2.php');
                        $("#excelpdfrm2").submit();
                    } else if (optn == 2) {
                        $("#excelpdfrm2").attr('action', 'excelexport.php');
                        $("#excelpdfrm2").submit();
                    }
                }
            </script>
            <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
                <thead>
                    <tr class="warning">
                        <td colspan="4">
                            <strong>Transporter Name : </strong><?php echo $display_text; ?><br>
                            <strong>Organisation : </strong><?php echo $organisation; ?>
                        </td>
                        <td colspan="3">
                            <strong>Period : </strong><?php echo $fromdate; ?> to <?php echo $todate; ?><br>
                            <?php if (isset($ob)) { ?><strong>Opening Balance : </strong>&#8377;<?php echo $ob; ?><?php } ?>
                        </td>
                    </tr>
                    <tr class="info">
                        <th style="text-align: center;">S/N</th>
                        <th style="text-align: center;">Date</th>
                        <th style="text-align: center;">Reference</th>
                        <th style="text-align: center;">Particulars</th>
                        <th style="text-align: right;">Dr.</th>
                        <th style="text-align: right;">Cr.</th>
                        <th style="text-align: right;">Balance</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                     $filter_ledg_array = $filter_ledg_array ?? [];
                    if (count($filter_ledg_array) > 0) {
                        $sl = 0;
                        $all_dr = 0;
                        $all_cr = 0;
                        $all_bal = 0;
                        //echo'<pre>';print_r($filter_ledg_array);
                        foreach ($filter_ledg_array as $key => $custrec) {

                            $type = $custrec['type'];
                            $id = $custrec['id'];
                            $invoice_no = $custrec['invoice_no'];

                            if ($type == 2) {
                                $dn_type = $custrec['invtype'];
                                $reference = $custrec['particular_name'];
                                $particular_name = $invoice_no;
                            } else if ($type == 6 || $type == 5 || $type == 3 || $type == 60) {
                                $particular_name = $custrec['particular_name'];
                                $reference = $invoice_no;
                            } else if ($type == 70) {
                                $particular_name = $invoice_no;
                                $reference = $custrec['invtype'];
                            } else if ($type == 90) {
                                $particular_name = $invoice_no;
                                $reference = $custrec['invtype'];
                            } else {
                                $particular_name = $invoice_no;
                                $reference = $custrec['invtype'];
                            }

                            $all_dr += $dr = $custrec['dr'];
                            if ($dr == "") $dr = '0.00';
                            $all_cr += $cr = $custrec['cr'];
                            if ($cr == "") $cr = '0.00';
                            $all_bal += $bal = $custrec['bal'];
                            $dr = number_format((float)$dr, 2, '.', '');
                            $cr = number_format((float)$cr, 2, '.', '');
                            $bal = number_format((float)$bal, 2, '.', '');
                            $createddate = $custrec['createddate'];
                            $createddate = date("d-m-Y", strtotime($createddate));
                            $sl++;
                            if ($type == 7) { ?>
                                <tr>
                                <?php } else { ?>
                                <tr onclick="showVendInvDtls(<?= $type ?>,<?= $id ?>,3,<?= $dn_type ?>)" style="cursor: pointer;" data-toggle="modal" data-target="#myModal2">
                                <?php } ?>
                                <td align="center"><?= $sl ?></td>
                                <td align="center"><?= $createddate ?></td>
                                <td align="center"><?= $reference ?></td>
                                <td align="center"><?= $particular_name ?></td>
                                <td align="right">&#8377;<?= $dr ?></td>
                                <td align="right">&#8377;<?= $cr ?></td>
                                <td align="right">&#8377;<?= $bal ?></td>
                                </tr>
                            <?php

                        }
                        $all_dr = number_format((float)$all_dr, 2, '.', '');
                        $all_cr = number_format((float)$all_cr, 2, '.', '');
                        $all_bal = number_format((float)$all_bal, 2, '.', '');
                            ?>
                            <tr>
                                <td colspan="4" align="right"><strong>Total</strong></td>
                                <td align="right">&#8377;<strong><?= $all_dr ?></strong></td>
                                <td align="right">&#8377;<strong><?= $all_cr ?></strong></td>
                                <!-- <td align="right">&#8377;<strong><?= $all_bal ?></strong></td> -->
                                <td align="right">&#8377;<strong><?= $bal ?></strong></td>
                            </tr>
                        <?php } else { ?>
                            <tr>
                                <td colspan="4" align="center"><strong style="color:red;">! No Transactions</strong></td>
                                <td align="right">&#8377;0.00</td>
                                <td align="right">&#8377;0.00</td>
                                <td align="right">&#8377;<?= $ob ?></td>
                            </tr>
                        <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
<?php
} else if ($action == "empoptions") {  //Changes for the details selct filed 08-04-2025
    ?>
    <select name="custid" id="custid" class="form-control select2" onchange="userfilter()">
        <option value="">Select Employee</option>
        <?php
        $sql = "SELECT y.id AS empSissionId, x.id AS empID, x.position AS desig, y.fullname AS name, d.dept_name, x.employee_id, y.status  FROM hr_employee_service_register x  JOIN mstr_emp y ON x.emp_name = y.id  JOIN hr_department d ON x.department_id = d.id  WHERE x.ref_id = 0  
        UNION 
        SELECT y.id AS empSissionId, x.id AS empID, x.position AS desig, x.emp_name AS name, d.dept_name, x.employee_id, y.status  FROM hr_employee_service_register x  JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id  JOIN hr_department d ON x.department_id = d.id  WHERE x.ref_id <> 0  ";

        $query = mysqli_query($con, $sql);
        while ($data = mysqli_fetch_object($query)) {
            if ($data->empSissionId == '0') {
                $optionName = "Other";
            } else {
                $statusDisplay = ($data->status == '1') ? '' : ('<span style="color: red; font-weight: bold;">(Resigned Employee)</span>');
                $optionName = $data->name . ' (' . $data->desig . ', ' . $data->dept_name . ', ' . $data->employee_id . ') ' . $statusDisplay;
            }
            if ($custid == $data->empSissionId) $sell = "selected";
            else $sell = ""; ?>

            <option value="<?php echo $data->empSissionId; ?>" <?php echo $sell; ?>> <?php echo $optionName; ?></option>
        <?php } ?>
    </select>
    <script type="text/javascript">
        $(document).ready(function() {
            $('.select2').select2();
        });
    </script>
<?php
} else if ($action == "emplist4ledgr") {
    $orgns = $_REQUEST['orgns'];
    $custid = $_REQUEST['custid'];
    $fmdate = $_REQUEST['fdts'];
    $fdts = date("Y-m-d", strtotime($fmdate));
    $todate = $_REQUEST['tdts'];
    $tdts = date("Y-m-d", strtotime($todate));

    if (isset($custid) && $custid != "") {
        $idstmt = "AND a.employee_name=$custid";
        $idstmt2 = "AND a.expense_reasons_subgroup=$custid";
        $idstmt3 = "AND c.nm=$custid"; //2
        $idstmt4 = "AND b.expns_for=$custid"; //2
        $idstmt5 = "AND b.particlr=$custid"; //2
        $idstmt6 = "AND a.seltypname=$custid";
        $idstmt99 = " AND x.paymentLedgerTo_no = '$custid' ";
        $idstmt66 = " AND b.payment_creditor = '$custid' ";
        $idstmt75 = " AND a.penalty_hldr_name = '$custid' ";
        $idstmt87 = " AND a.penalty_hldr_name = '$custid' ";
        $idstmt69 = " AND b.emp_id = '$custid' ";
        $idstmt15 = " AND b.clientnm = '$custid' "; 
    } else {
        $idstmt = "";
        $idstmt2 = "";
        $idstmt3 = "";
        $idstmt4 = "";
        $idstmt5 = "";
        $idstmt6 = "";
        $idstmt7 = "";
        $idstmt99 = "";
        $idstmt66 = "";
        $idstmt75 = "";
        $idstmt87 = "";
        $idstmt69 = "";
        $idstmt15 = "";
    }
    //$orgnname=$db->shownamefromidAlt("organisation","prj_organisation","id=$orgns");

    if ($orgns == 1000) {
        $orgnname = "All";
        $orgstmt = "";
        $orgstmt1 = "";
        $orgstmt2 = "";
        $orgstmt3 = "";
        $orgstmt4 = "";
        $orgstmt5 = "";
        $orgstmt6 = "";
        $orgstmt7 = "";
        $orgstmt8 = "";
        $orgstmt9 = "";
        $orgstmt99 = "";
        $orgstmt66 = "";
        $orgstmt75 = "";
        $orgstmt87 = "";
    } else {
        $orgstmt = "AND a.org=$orgns";
        $orgstmt1 = "AND a.org_id=$orgns";
        $orgstmt2 = "AND b.organisation=$orgns";
        $orgstmt3 = "AND b.org_id=$orgns";
        $orgstmt4 = "AND a.orgnsn=$orgns";
        $orgstmt5 = "AND a.orgnsn_name=$orgns";
        $orgstmt6 = "AND a.organisation=$orgns";
        $orgstmt7 = "AND c.organisation=$orgns";
        $orgstmt8 = "AND b.to_org_id=$orgns";
        $orgstmt9 = "AND a.orgn=$orgns";
        $orgstmt99 = " AND x.orgId= '$orgns'";
        $orgstmt66 = "AND b.org_id=$orgns";
        $orgstmt75 = " AND a.organization_name= '$orgns'";
        $orgstmt87 = " AND a.organization_name= '$orgns'";
        $orgnname = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$orgns");
    }

    //==========details===============
    $ledgrres = mysqli_query($con, "SELECT * FROM (
        (SELECT 4 AS usertype, 1 AS type, a.id, a.employee_name AS userid,d.id as user_idEmp, d.fullname AS username, NULL AS gstin, a.ref_no AS invoice_no, b.amount AS cr, NULL AS dr, b.exp_dt AS createddate  FROM exp_journal_entry a  RIGHT JOIN exp_journal_expenditure b ON a.id=b.journal_id LEFT JOIN mstr_emp d ON d.id=a.employee_name  WHERE a.finl_aprvl='1' $orgstmt6 $idstmt)
        
        UNION ALL
        (SELECT 4 AS usertype, 2 AS type, b.id, a.expense_reasons_subgroup,d.id as user_idEmp, d.fullname AS username, NULL AS gstin, b.ref_no AS invoice_no, NULL AS cr, a.amount AS dr, a.exp_dt AS createddate FROM exp_journal_expenditure a LEFT JOIN exp_journal_entry b ON a.journal_id=b.id LEFT JOIN mstr_emp d ON d.id=a.expense_reasons_subgroup WHERE  b.finl_aprvl='1' AND FIND_IN_SET(a.expense_reasons , '$Empsubtypes') $orgstmt2 $idstmt2)

        UNION ALL (SELECT 4 AS usertype, 90 AS type,x.id, x.paymentLedgerTo_no AS userid,d.id as user_idEmp, d.fullname AS username,NULL AS gstin,x.reqNo AS invoice_no,NULL AS cr,x.reqAmount AS dr, DATE_FORMAT(x.createdDt, '%Y-%m-%d') AS createddate FROM `fin_direct_payments` x LEFT JOIN mstr_emp d ON (x.paymentLedgerTo_no= d.id) WHERE FIND_IN_SET(x.paymentLdrHdId , '$Empsubtypes') AND x.status='1' AND x.paymentType_code IN ('5') $orgstmt99 $idstmt99 )
        
        UNION ALL (SELECT 4 AS usertype, 5 AS type, a.id, c.nm, d.id as user_idEmp, d.fullname, NULL AS gstin, a.adj_no AS invoice_no, NULL AS cr, c.dbt AS dr, a.entry_date AS createddate FROM adjustment_entry a LEFT JOIN adjustment_entry_details c ON c.adj_id=a.id LEFT JOIN mstr_emp d ON c.nm=d.id  WHERE a.status=1 $orgstmt1 AND c.dc_typ=1 $idstmt3  AND FIND_IN_SET(c.inv_typ , '$Empsubtypes') )

        -- (SELECT 4 AS usertype, 5 AS type, a.id, c.nm, d.id as user_idEmp, d.fullname, NULL AS gstin, a.adj_no AS invoice_no, NULL AS cr, c.crdt AS dr, a.entry_date AS createddate FROM adjustment_entry a LEFT JOIN adjustment_entry_details c ON c.adj_id=a.id LEFT JOIN mstr_emp d ON c.nm=d.id  WHERE a.status=1 $orgstmt1 AND c.dc_typ=2 $idstmt3  AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE FIND_IN_SET(b.inv_typ , '$Empsubtypes') AND dc_typ=1) ) )

        UNION ALL
        (SELECT 4 AS usertype, 5 AS type, a.id, c.nm, d.id as user_idEmp, d.fullname, NULL AS gstin, a.adj_no AS invoice_no, c.crdt AS cr, NULL AS dr, a.entry_date AS createddate FROM adjustment_entry a  LEFT JOIN adjustment_entry_details c ON c.adj_id=a.id  LEFT JOIN mstr_emp d ON c.nm=d.id  WHERE a.status=1 $orgstmt1 AND c.dc_typ=2 $idstmt3 AND FIND_IN_SET(c.inv_typ , '$Empsubtypes'))

        -- (SELECT 4 AS usertype, 5 AS type, a.id, c.nm, d.id user_idEmp, d.fullname, NULL AS gstin, a.adj_no AS invoice_no, c.dbt AS cr, NULL AS dr, a.entry_date AS createddate FROM adjustment_entry a  LEFT JOIN adjustment_entry_details c ON c.adj_id=a.id  LEFT JOIN mstr_emp d ON c.nm=d.id  WHERE a.status=1 $orgstmt1 AND c.dc_typ=1 $idstmt3 AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE FIND_IN_SET(b.inv_typ , '$Empsubtypes') AND dc_typ=1 ))
        
        UNION ALL
        (SELECT 4 AS usertype, 6 AS type, a.id, b.expns_for,d.id as user_idEmp, d.fullname AS username, NULL AS gstin, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_expense b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN mstr_emp d ON d.id=b.expns_for WHERE a.pay_approval_stat='2' $orgstmt5 $idstmt4 AND a.trnscto='Expense' AND a.trnsc_type='Credit')
        
        UNION ALL
        (SELECT 4 AS usertype, 6 AS type, a.id, b.expns_for,d.id as user_idEmp, d.fullname AS username, NULL AS gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_expense b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN mstr_emp d ON d.id=b.expns_for WHERE a.pay_approval_stat='2' $orgstmt5 $idstmt4 AND a.trnscto='Expense' AND a.trnsc_type='Debit')

        UNION ALL
        (SELECT 4 AS usertype, 6 AS type, a.id, b.clientnm AS userid, d.id as user_idEmp, d.fullname AS username, NULL AS gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id LEFT JOIN mstr_emp d ON d.id=b.clientnm  WHERE a.pay_approval_stat = '2'   $orgstmt5 $idstmt15 AND a.trnsc_type = 'Credit' AND FIND_IN_SET(b.debtor_typ , '$Empsubtypes'))

        UNION ALL
        (SELECT 4 AS usertype, 6 AS type, a.id, b.clientnm AS userid, d.id as user_idEmp, d.fullname AS username, NULL AS gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_collection b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id  LEFT JOIN mstr_emp d ON d.id=b.clientnm WHERE a.pay_approval_stat = '2'   $orgstmt5 $idstmt15 AND a.trnsc_type = 'Debit' AND FIND_IN_SET(b.debtor_typ , '$Empsubtypes'))

        
        UNION ALL
        (SELECT 4 AS usertype, 6 AS type, a.id, b.particlr,d.id as user_idEmp, d.fullname AS username, NULL AS gstin, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN mstr_emp d ON d.id=b.particlr WHERE a.pay_approval_stat='2' $orgstmt5 $idstmt5 AND a.trnscto='Others' AND a.trnsc_type='Credit' AND FIND_IN_SET(b.othrhd, '$Empsubtypes2'))
        
        UNION ALL
        (SELECT 4 AS usertype, 6 AS type, a.id, b.particlr,d.id as user_idEmp, d.fullname AS username, NULL AS gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN mstr_emp d ON d.id=b.particlr WHERE a.pay_approval_stat='2' $orgstmt5  $idstmt5 AND a.trnscto='Others' AND a.trnsc_type='Debit' AND FIND_IN_SET(b.othrhd, '$Empsubtypes2'))
        
        UNION ALL
        (SELECT 4 AS usertype, 60 AS type, a.id, b.payment_creditor,d.id as user_idEmp, d.fullname AS username, NULL AS gstin, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id=b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN mstr_emp d ON d.id=b.payment_creditor WHERE a.pay_approval_stat='2' $orgstmt66 $idstmt66 AND a.trnscto='Patty_Cash' AND a.trnsc_type='Credit' AND FIND_IN_SET(b.head_id, '$Empsubtypes2') )
        
        UNION ALL
        (SELECT 4 AS usertype, 60 AS type, a.id, b.payment_creditor,d.id as user_idEmp, d.fullname AS username, NULL AS gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id=b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN mstr_emp d ON d.id=b.payment_creditor WHERE a.pay_approval_stat='2' $orgstmt66  $idstmt66 AND a.trnscto='Patty_Cash' AND a.trnsc_type='Debit' AND FIND_IN_SET(b.head_id, '$Empsubtypes2'))
        
        UNION ALL
        (SELECT 4 AS usertype, 69 AS type, a.id, b.emp_id,d.id user_idEmp, d.fullname AS username, NULL AS gstin, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_fnf b ON a.id=b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN mstr_emp d ON d.id=b.emp_id WHERE a.pay_approval_stat='2' $orgstmt66 $idstmt69 AND a.trnscto='FNF' AND a.trnsc_type='Credit')
        
        UNION ALL
        (SELECT 4 AS usertype, 69 AS type, a.id, b.emp_id,d.id as  user_idEmp, d.fullname AS username, NULL AS gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_fnf b ON a.id=b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN mstr_emp d ON d.id=b.emp_id WHERE a.pay_approval_stat='2' $orgstmt66 $idstmt69 AND a.trnscto='FNF' AND a.trnsc_type='Debit')
        
        
        UNION ALL
        (SELECT 4 AS usertype, 75 AS type, a.id, a.penalty_hldr_name,d.id as user_idEmp, d.fullname AS username,  NULL AS gstin, a.id AS invoice_no, NULL AS cr, a.total_pnlty_impse AS dr,  DATE_FORMAT(a.created_on, '%Y-%m-%d') AS createddate  FROM prj_penalty_dtls a  LEFT JOIN mstr_emp d ON d.id = a.penalty_hldr_name  WHERE a.status='1' $orgstmt75 $idstmt75  AND a.penalty_for='employee')

		UNION ALL
        (SELECT 4 AS usertype, 87 AS type, f.id, a.penalty_hldr_name,d.id as user_idEmp, d.fullname AS username,  NULL AS gstin, f.id AS invoice_no, f.wvoff_rqst_amnt AS cr, NULL AS dr,  DATE_FORMAT(f.created_on, '%Y-%m-%d') AS createddate  FROM prj_waveoff f  INNER JOIN prj_penalty_dtls a ON f.pnlty_id = a.id  LEFT JOIN mstr_emp d ON d.id = a.penalty_hldr_name  WHERE f.status='1' $orgstmt87 $idstmt87  AND a.penalty_for='employee')

        UNION ALL
        (SELECT 4 AS usertype, 7 AS type, a.id, a.seltypname, d.id as user_idEmp, d.fullname AS username, NULL AS gstin, 'Opening Balance' AS invoice_no,
          CASE WHEN a.amt_type='Credit' THEN ABS(a.opnbalamt) ELSE NULL END AS cr,
          CASE WHEN a.amt_type='Debit' THEN ABS(a.opnbalamt) ELSE NULL END AS dr,
          a.opnbal_date AS createddate FROM fin_opening_balance a LEFT JOIN mstr_emp d ON d.id=a.seltypname WHERE a.status='1' $orgstmt4 AND FIND_IN_SET(a.opnbalfor, '$Empsubtypes') AND a.opnbal_date>='$fdts' $idstmt6)
    ) results
    ORDER BY createddate ASC");
    
    $credcnt = mysqli_num_rows($ledgrres);
    $finreport = array();
    while ($ledgrrec = mysqli_fetch_assoc($ledgrres)) {
        $usertype = $ledgrrec['usertype'];
        // $username = ucwords(strtolower(trim($ledgrrec['username'])));
        $username = ucwords(strtolower(trim($ledgrrec['user_idEmp'])));
        if ($username != "") $finreport[$username][] = $ledgrrec;
    }
    // echo"<br><pre>";print_r($finreport);echo"</pre>";
    ksort($finreport);
    //==========details=============== ?>
    <div class="panel-body" id="custlist4ledgerdiv" style="padding: 5px;max-height:420px;overflow:auto;">
        <form id="cfr_frm" method="POST">
            <input type="hidden" id="from_date" name="from_date" value="<?= $fdts ?>">
            <input type="hidden" id="to_date" name="to_date" value="<?= $tdts ?>">
            <input type="hidden" id="orgns" name="orgns" value="<?= $orgns ?>">
            <input type="hidden" id="cust_id" name="cust_id">
        </form>

        <form method="POST" id="excelpdfrm2">
            <input type="hidden" name="action" value="userledgstmt">
            <input type="hidden" id="us_type" name="us_type" value="<?= $usertype ?>">
            <input type="hidden" id="organisation_id2" name="organisation_id" value="">
            <input type="hidden" id="frm_date2" name="frm_date" value="">
            <input type="hidden" id="t_date2" name="t_date" value="">
            <input type="hidden" id="c_id2" name="c_id" value="">
        </form>

        <table class="table table-hover table-bordered" id="mdfr" width="100%">
            <thead>
                <tr>
                    <td colspan="4" align="center">
                        <strong>Period : </strong><?= $fmdate ?> to <?= $todate ?>
                    </td>
                    <td colspan="4" align="center">
                        <strong>Organisation : </strong><?= $orgnname ?>
                    </td>
                </tr>
                <tr class="info">
                    <th>S/N</th>
                    <th>Name</th>
                    <th>Head</th>
                    <th>GSTIN</th>
                    <th style="text-align: right;">Opening Balance</th>
                    <th style="text-align: right;">Total Debit</th>
                    <th style="text-align: right;">Total Credit</th>
                    <th style="text-align: right;">Closing Balance</th>
                </tr>
            </thead>
            <tbody>
                <?php
                //=========employee's report==========
                $sl = 0;
                $all_obamnt = 0;
                $all_dramnt = 0;
                $all_cramnt = 0;
                $all_cbamnt = 0;
                $hdname = "Employee";

                $fromTs = strtotime($fdts);
                $toTs   = strtotime($tdts);

                foreach ($finreport as $usrnm => $usrdtl) {

                    $usrid = $usrdtl[0]['userid'];
                    $sl++;

                    $tot_cr = 0.0;
                    $tot_db = 0.0;

                    if ($orgns == 1000) {
                        $opnbalamt = $db->shownamefromidAlt( "opnbalamt", "fin_opening_balance", "seltypname=$usrid AND opnbalfor=$usertype AND opnbal_date<'$fdts'" );
                    } else {
                        $opnbalamt = $db->shownamefromidAlt("opnbalamt","fin_opening_balance","seltypname=$usrid AND opnbalfor=$usertype AND orgnsn=$orgns AND opnbal_date<'$fdts'");
                    }

                    if ($opnbalamt === "" || $opnbalamt === null) $opnbalamt = 0;
                    $opening_balamnt = (float)$opnbalamt;

                    $gstin = "";
                    foreach ($usrdtl as $usrrec) {
                        //==========conditions============
                        $ledg  = $usrrec;
                        $adjid = $ledg['id'];
                        $gstin = $ledg['gstin'] ?? "";

                        //========for Adjustment entry========
                        if ($ledg['type'] == 5) {

                            if (!empty($ledg['dr'])) {
                                $dbcnt = $db->shownamefromidAlt("count(id)","adjustment_entry_details","adj_id=$adjid AND dc_typ=1");
                                if ($dbcnt > 1) {
                                    $ledg['dr'] = $db->shownamefromidAlt("dbt","adjustment_entry_details","adj_id=$adjid AND dc_typ=1 AND inv_typ=$usertype AND nm=$usrid");
                                }
                            } elseif (!empty($ledg['cr'])) {
                                $cdcnt = $db->shownamefromidAlt("count(id)","adjustment_entry_details","adj_id=$adjid AND dc_typ=2");
                                if ($cdcnt > 1) {
                                    $ledg['cr'] = $db->shownamefromidAlt("crdt","adjustment_entry_details","adj_id=$adjid AND dc_typ=2 AND inv_typ=$usertype AND nm=$usrid");
                                }
                            }
                        }

                        $dr = isset($ledg['dr']) ? (float)$ledg['dr'] : 0.0;
                        $cr = isset($ledg['cr']) ? (float)$ledg['cr'] : 0.0;

                        $createdTs = strtotime($ledg['createddate']);

                        if ($createdTs >= $fromTs && $createdTs <= $toTs) {
                            $tot_db += $dr;
                            $tot_cr += $cr;
                        } elseif ($createdTs < $fromTs) {
                            $opening_balamnt = $opening_balamnt + $cr - $dr;
                        }
                        //=============from to date specific============

                        unset($ledg);
                    }

                    $closing_balance = $opening_balamnt + $tot_cr - $tot_db;

                    $all_obamnt += $opening_balamnt;
                    $all_dramnt += $tot_db;
                    $all_cramnt += $tot_cr;
                    $all_cbamnt += $closing_balance;

                    $opening_balamnt = number_format($opening_balamnt, 2, '.', '');
                    $tot_db          = number_format($tot_db, 2, '.', '');
                    $tot_cr          = number_format($tot_cr, 2, '.', '');
                    $closing_balance = number_format($closing_balance, 2, '.', '');

                    $optionName = $db->getAllemployeedetailsRsp($usrid);
                    if ($optionName == '') {
                        // $optionName = $usrnm;
                        $optionName = $db->shownamefromidAlt("fullname","mstr_emp","id=$usrid");
                    } ?>
                    <tr>
                        <td><?= $sl ?></td>
                        <td>
                            <a onclick="showempledger(<?php echo $usrid; ?>)" style="text-decoration: none;cursor: pointer;" data-toggle="modal" data-target="#myModal"> <?php echo $optionName; ?> </a>
                        </td>
                        <td><?php echo $hdname; ?></td>
                        <td><?php echo displayValueOrNA($gstin); ?></td>
                        <td align="right">&#8377;<?php echo $opening_balamnt; ?></td>
                        <td align="right">&#8377;<?php echo $tot_db; ?></td>
                        <td align="right">&#8377;<?php echo $tot_cr; ?></td>
                        <td align="right">&#8377;<?php echo $closing_balance; ?></td>
                    </tr>
                <?php
                }

                if ($credcnt > 0) {

                    $all_obamnt = number_format($all_obamnt, 2, '.', '');
                    $all_dramnt = number_format($all_dramnt, 2, '.', '');
                    $all_cramnt = number_format($all_cramnt, 2, '.', '');
                    $all_cbamnt = number_format($all_cbamnt, 2, '.', ''); ?>
                    <tr>
                        <td colspan="4" align="right"><strong>TOTAL</strong></td>
                        <td align="right">&#8377;<strong><?php echo $all_obamnt; ?></strong></td>
                        <td align="right">&#8377;<strong><?php echo $all_dramnt; ?></strong></td>
                        <td align="right">&#8377;<strong><?php echo $all_cramnt; ?></strong></td>
                        <td align="right">&#8377;<strong><?php echo $all_cbamnt; ?></strong></td>
                    </tr>
                <?php
                }
                //=========employee's report==========
                ?>
            </tbody>
        </table>
    </div>
<?php
} else if ($action == "empledgerstmt") {
    $from_date = $_POST['from_date'];
    $to_date = $_POST['to_date'];
    $orgns = $_POST['orgns'];
    $cust_id = $_POST['cust_id'];

    $fmfd = date("d-m-Y", strtotime($from_date));
    $fmtd = date("d-m-Y", strtotime($to_date));
    //echo"<br>from_date=".$from_date;
    //==============use function=========
    $en_ledgdtls = $db->getEmpLedgerstatement($from_date, $to_date, $orgns, $cust_id);
    $ledgdtls = json_decode($en_ledgdtls, true);
    $fromdate = $ledgdtls['fromdate'];
    $todate = $ledgdtls['todate'];
    $organisation = $ledgdtls['organisation'];
    $companynm = $ledgdtls['companynm'];
    $ob = $ledgdtls['ob'];
    if (isset($ledgdtls['filter_ledg_array'])) {
        $filter_ledg_array = $ledgdtls['filter_ledg_array'];
    }

    // 08-04-2025 for detials view of the name #sree        
    $optionName = $db->getAllemployeedetailsRsp($cust_id);
    if ($optionName == '') {
        $optionName = $usrnm;
    }
    //==============use function=========  ?>

    <div class="panel panel-info" style="margin-top: 10px;margin-bottom: 0px;">
        <div class="panel-heading">
            <div class="row">

                <div class="col-md-9">
                    <strong><?= ucwords(strtolower($companynm)) ?> LEDGER</strong>
                </div>
                <div class="col-md-1" align="right">
                    <button type="submit" class="btn btn-primary" style="font-weight:600" onclick="excelpdf2(1)">PDF</button>
                </div>
                <div class="col-md-1" align="right">
                    <button type="submit" class="btn btn-warning" style="font-weight:600" onclick="excelpdf2(2)">Excel</button>
                </div>

                <div class="col-md-1" align="right">
                    <button onclick="printlist('showledgerstmtdiv','Employee Ledger Statement')" class="btn btn-primary" style="font-weight:600">Print</button>
                </div>
            </div>
        </div>
        <div class="panel-body" id="showledgerstmtdiv">

            <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
                <thead>
                    <tr class="warning">
                        <td colspan="5">
                            <strong>Employee Name : </strong><?php echo $companynm; ?><br>
                            <strong>Designation : </strong><?php echo $optionName; ?><br>
                            <strong>Organisation : </strong><?php echo $organisation; ?>
                        </td>
                        <td colspan="4">
                            <strong>Period : </strong><?= $fromdate ?> to <?= $todate ?><br>
                            <?php if (isset($ob)) { ?><strong>Opening Balance : </strong>&#8377;<?= $ob ?><?php } ?>
                        </td>
                    </tr>
                    <tr class="info">
                        <th style="text-align: center;">S/N</th>
                        <th style="text-align: center;">Date</th>
                        <th style="text-align: center;">Reference</th>
                        <th style="text-align: center;">Particulars</th>
                        <th style="text-align: right;">Final Approved By</th>
                        <th style="text-align: right;">Final Approval Dt.</th>
                        <th style="text-align: right;">Dr.</th>
                        <th style="text-align: right;">Cr.</th>
                        <th style="text-align: right;">Balance</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                     $filter_ledg_array = $filter_ledg_array ?? [];
                    if (count($filter_ledg_array) > 0) {
                        $sl = 0;
                        $all_dr = 0;
                        $all_cr = 0;
                        $all_bal = 0;
                        //echo'<pre>';print_r($filter_ledg_array);
                        foreach ($filter_ledg_array as $key => $custrec) {

                            $type = $custrec['type'];
                            $id = $custrec['id'];
                            $invoice_no = $custrec['invoice_no'];


                            if ($type == 6 || $type == 5 || $type == 3 || $type == 2 || $type == 60 || $type == 69) {
                                $particular_name = $custrec['particular_name'];
                                $reference = $invoice_no;
                            } else if ($type == 90) {
                                $particular_name = $invoice_no;
                                $reference = $custrec['invtype'];
                            } else {
                                $particular_name = $invoice_no;
                                $reference = $custrec['invtype'];
                            }

                            $DateAndApprovers = [];
                            if ($type == '1' || $type == '2') {
                                $DateAndApprovers = $db->getApproverAndApprovalDt('exp_journal_entry', $id);
                            } elseif ($type == '5') {
                                $DateAndApprovers = $db->getApproverAndApprovalDt('adjustment_entry', $id);
                            } elseif ($type == '6' || $type == '60' || $type == '69') {
                                $DateAndApprovers = $db->getApproverAndApprovalDt('fin_payment_entry', $id);
                            } elseif ($type == '90') {
                                $DateAndApprovers = $db->getApproverAndApprovalDt('fin_direct_payments', $id);
                            } elseif ($type == '75') {
                                $penaltyhistory = mysqli_query($con, "SELECT h.created_on, e.fullname 
                                    FROM prj_penalty_history_dtls h 
                                    LEFT JOIN mstr_emp e ON e.id = h.created_by 
                                    WHERE h.penalty_id = $id 
                                    ORDER BY h.created_on DESC LIMIT 1");
                                $phrow = mysqli_fetch_assoc($penaltyhistory);
                                if ($phrow) {
                                    $DateAndApprovers[0] = $phrow['created_on'];
                                    $DateAndApprovers[1] = $phrow['fullname'];
                                }
                            } elseif ($type == '87') {
                                $waveoffhistory = mysqli_query($con, "SELECT h.created_on, e.fullname 
                                    FROM prj_waveoff_history_dtls h 
                                    LEFT JOIN mstr_emp e ON e.id = h.created_by 
                                    WHERE h.waveoff_id = $id 
                                    ORDER BY h.created_on DESC LIMIT 1");
                                $wrow = mysqli_fetch_assoc($waveoffhistory);
                                if ($wrow) {
                                    $DateAndApprovers[0] = $wrow['created_on'];
                                    $DateAndApprovers[1] = $wrow['fullname'];
                                }
                            }

                            if (!empty($DateAndApprovers) && isset($DateAndApprovers[0], $DateAndApprovers[1])) {
                                $finalAppDt    = displayValueOrNA($DateAndApprovers[0],'date','d-m-Y h:i:s a');// date('d-m-Y h:i:s a', strtotime($DateAndApprovers[0])); // approval date
                                $finalApprover = $DateAndApprovers[1]; // approver name
                            } else {
                                $finalAppDt    = '--';
                                $finalApprover = '--';
                            }

                            $all_dr += $dr = $custrec['dr'];
                            if ($dr == "") $dr = '0.00';
                            $all_cr += $cr = $custrec['cr'];
                            if ($cr == "") $cr = '0.00';
                            $all_bal += $bal = $custrec['bal'];
                            $dr = number_format((float)$dr, 2, '.', '');
                            $cr = number_format((float)$cr, 2, '.', '');
                            $bal = number_format((float)$bal, 2, '.', '');
                            $createddate = $custrec['createddate'];
                            $createddate = displayValueOrNA($createddate,'date','d-m-Y'); //date("d-m-Y", strtotime($createddate));
                            $sl++;
                            if ($type == 7) { ?>
                                <tr>
                                <?php } else { ?>
                                <tr onclick="showVendInvDtls(<?php echo $type; ?>,<?php echo $id; ?>,4)" style="cursor: pointer;" data-toggle="modal" data-target="#myModal2">
                                <?php } ?>
                                <td align="center"><?php echo $sl; ?></td>
                                <td align="center"><?php echo $createddate; ?></td>
                                <td align="center"><?php echo displayValueOrNA($reference); ?></td>
                                <td align="center"><?php echo displayValueOrNA($particular_name); ?></td>
                                <td align="center"><?php echo displayValueOrNA($finalApprover); ?></td>
                                <td align="center"><?php echo $finalAppDt; ?></td>
                                <td align="right">&#8377;<?php echo $dr; ?></td>
                                <td align="right">&#8377;<?php echo $cr; ?></td>
                                <td align="right">&#8377;<?php echo $bal; ?></td>
                                </tr>
                            <?php

                        }
                        $all_dr = number_format((float)$all_dr, 2, '.', '');
                        $all_cr = number_format((float)$all_cr, 2, '.', '');
                        $all_bal = number_format((float)$all_bal, 2, '.', '');
                            ?>
                            <tr>
                                <td colspan="6" align="right"><strong>Total</strong></td>
                                <td align="right">&#8377;<strong><?= $all_dr ?></strong></td>
                                <td align="right">&#8377;<strong><?= $all_cr ?></strong></td>
                                <!-- <td align="right">&#8377;<strong><?= $all_bal ?></strong></td> -->
                                <td align="right">&#8377;<strong><?= $bal ?></strong></td>
                            </tr>
                        <?php } else { ?>
                            <tr>
                                <td colspan="6" align="center"><strong style="color:red;">! No Transactions</strong></td>
                                <td align="right">&#8377;0.00</td>
                                <td align="right">&#8377;0.00</td>
                                <td align="right">&#8377;<?= $ob ?></td>
                            </tr>
                        <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
    <script type="text/javascript">
        function excelpdf2(optn) {
            if (optn == 1) {
                $("#excelpdfrm2").attr('action', 'pdfdownload2.php');
                $("#excelpdfrm2").submit();
            } else if (optn == 2) {
                $("#excelpdfrm2").attr('action', 'excelexport.php');
                $("#excelpdfrm2").submit();
            }
        }
    </script>
<?php
} else if ($action == "getUsers") {
    if (isset($_GET['org'])) {
        $org = $_GET['org'];
        $hed = $_GET['hed'];
        //if($hed==2)$orgm = "AND b.org =$org"; 
    } ?>
    <script type="text/javascript">
        if (window.history.replaceState) {
            window.history.replaceState(null, null, window.location.href);
        }

        function getUserDetails(hed) {
            $("#orgdtls").hide();
            $("#errordiv").hide();
            $('#loadtb').html("");
            var org = $("#org").val();
            var nm = $("#nm").val();
            $('#custdtldiv').load('util2.php?action=getUserDtl&nm=' + nm + '&org=' + org + '&hed=' + hed).fadeIn('fast');
        }

        function getMaterialDetails(val, hed) {
            var orgid = $("#org").val();
            var dn_type = $("#dn_type").val();
            $("#errordiv").hide();
            if (val != '') {
                $('#loadtb').load('util2.php?action=getUserMatDtl&invno=' + val + '&hed=' + hed + '&dn_type=' + dn_type).fadeIn('fast');
                $('#orgdtls').load('util2.php?action=getUserOrgDtl&invno=' + val + '&orgid=' + orgid + '&hed=' + hed).fadeIn('fast');
                $('#projectdiv').load('util2.php?action=getPrjDtl&invno=' + val + '&orgid=' + orgid + '&hed=' + hed).fadeIn('fast');
            } else {
                $("#loadtb").hide();
                $("#orgdtls").hide();
            }
        }


        $(function() {
            $('#ddt').datetimepicker({
                format: 'YYYY-MM-DD'
            });
        });
    </script>

    <?php

    if ($hed == 1) { //Supplier
        $usertype = "Supplier";
        $sss = $db->getRecordsfromDatabase("a.id,a.supplier_name as username", "prj_supplier a LEFT JOIN fin_inv_proc_supplier b ON a.id=b.suplr_id", "b.apv_status='1' AND b.challan_no!='' AND a.status='1' AND b.org_id =$org GROUP BY a.id", "", "");
    } else if ($hed == 2) { //Vendor
        $usertype = "Vendor";
        $sss = $db->getRecordsfromDatabase("a.id,a.vendor_name as username", "prj_vendor a LEFT JOIN fin_voucher b ON a.id=b.vendornm", "b.status=6 AND b.invno!='' AND a.status='1' AND b.org =$org GROUP BY a.id", "", "");
    } else if ($hed == 3) { //Transporter
        $usertype = "Transporter";
        $sss = $db->getRecordsfromDatabase("a.id,a.transport_name as username", "prj_transport a LEFT JOIN transport_entry b ON a.id=b.transporter", "b.status='1' AND b.invno!='' AND a.status='1' AND b.org =$org GROUP BY a.id", "", "");
    }
    ?>

    <div class="col-md-12" style="padding:0px;">
        <div class="col-md-2">
            <div class="form-group">
                <label for="nm"><?= $usertype ?></label>
                <!-- <select name="nm" id="nm" class="form-control" onchange="getState(),getInvoice()"> -->
                <select name="nm" id="nm" class="form-control select2" onchange="getUserDetails(<?= $hed ?>)">
                    <option value="">Select <?= $usertype ?></option>
                    <?php while ($rs = $sss->fetch_object()) {
                        $idk = $rs->id;
                        $username = $rs->username;
                        $username = ucwords(strtolower($username));
                    ?>
                        <option value="<?= $idk ?>"><?= $username ?></option>
                    <?php
                    } ?>
                </select>
            </div>
        </div>
        <div class="col-md-6" id="custdtldiv" style="padding:0px;display:none;"></div>
        <div class="col-md-4" id="projectdiv" style="padding:0px;display:none;"></div>
    </div>

    <div class="col-md-12">
        <div id="loadtb"></div>
    </div>
    <script type="text/javascript">
        $('.select2').select2();
    </script>

<?php
} else if ($action == "getUserDtl") {
    $nm = $_REQUEST['nm'];
    $org = $_REQUEST['org'];
    $hed = $_REQUEST['hed'];
    if ($hed == 1) { //supplier
        $user_type_name = "Supplier";
        $ssw = $db->getRecordsfromDatabase("a.sup_tin_no,b.sname", "prj_supplier a LEFT JOIN prj_state b ON a.bilstate=b.id", "a.id=$nm", "", "");
        while ($rrw = $ssw->fetch_object()) {
            //$bilstate = $rrw->bilstate;
            $sname = $rrw->sname;
            $gstin = $rrw->sup_tin_no;
        }
        $sqs = $db->getRecordsfromDatabase("id,challan_no AS invoice_no", "fin_inv_proc_supplier", "suplr_id='$nm' AND apv_status='1' AND challan_no!='' AND org_id =$org GROUP BY id", "", "");
    } else if ($hed == 2) { //Vendor
        $user_type_name = "Vendor";
        $ssw = $db->getRecordsfromDatabase("a.tin_no,b.sname", "prj_vendor a LEFT JOIN prj_state b ON a.bilstate=b.id", "a.id=$nm", "", "");
        while ($rrw = $ssw->fetch_object()) {
            //$bilstate = $rrw->bilstate;
            $sname = $rrw->sname;
            $gstin = $rrw->tin_no;
        }
        $sqs = $db->getRecordsfromDatabase("id,invno AS invoice_no", "fin_voucher", "vendornm='$nm' AND status=3 AND invno!='' AND org =$org GROUP BY id", "", "");
    } else if ($hed == 3) { //Transporter
        $user_type_name = "Transporter";
        $ssw = $db->getRecordsfromDatabase("a.gstin,b.sname", "prj_transport a LEFT JOIN prj_state b ON a.bilstate=b.id", "a.id=$nm", "", "");
        while ($rrw = $ssw->fetch_object()) {
            //$bilstate = $rrw->bilstate;
            $sname = $rrw->sname;
            $gstin = $rrw->gstin;
        }
        $sqs = $db->getRecordsfromDatabase("id,invno AS invoice_no", "transport_entry", "transporter='$nm' AND status='1' AND invno!='' AND org =$org GROUP BY id", "", "");
    } else if ($hed == 4) $user_type_name = "Employee";
    else if ($hed == 11) $user_type_name = "Customer"; ?>
    <div class="col-md-3" style="padding:0px;">
        <div class="form-group">
            <label for="st"><?= $user_type_name ?> State</label>
            <input type="text" name="st" id="st" value="<?= $sname ?>" class="form-control" readonly>
        </div>
    </div>
    <div class="col-md-3" style="padding-right:0px;">
        <div class="form-group">
            <label for="st">GST No.</label>
            <input type="text" name="custgst" id="custgst" value="<?= $gstin ?>" class="form-control" readonly>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="invno">Invoice</label>
            <select name="invno" id="invno" class="form-control" onchange="getMaterialDetails(this.value,<?= $hed ?>)">
                <option value="">Select Invoice</option>
                <?php while ($rp = $sqs->fetch_object()) {
                    $invid = $rp->id;
                    $invoice_no = $rp->invoice_no;
                ?><option value="<?php echo $invid; ?>"><?php echo $invoice_no; ?></option><?php
                                                                                        } ?>
            </select>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label for="cn_no">Credit Note No.</label>
            <input type="text" name="cn_no" id="cn_no" class="form-control">
        </div>
    </div>
    <?php
} else if ($action == "getPrjDtl") {
    //$nm = $_REQUEST['nm'];
    $org = $_REQUEST['org'];
    $hed = $_REQUEST['hed'];
    $inv_id = $_REQUEST['invno'];

    if ($hed == 2) { //Vendor
        $usertype = "Vendor";
        $prj_id = $db->shownamefromidAlt("projnm", "fin_voucher", "id=$inv_id");
        $pname = $db->shownamefromidAlt("pname", "prj_project", "id IN(SELECT projnm FROM fin_voucher WHERE id=$inv_id)");
        $jon = $db->shownamefromidAlt("jon", "prj_joborder_req", "id IN(SELECT joborder FROM fin_voucher WHERE id=$inv_id)");
        $joborder_id = $db->shownamefromidAlt("joborder", "fin_voucher", "id=$inv_id");
    } else if ($hed == 3) { //Transporter
        $usertype = "Transporter";
        $prj_id = $db->shownamefromidAlt("project", "transport_entry", "id=$inv_id");
        $sub_prj_id = $db->shownamefromidAlt("subproj", "transport_entry", "id=$inv_id");
        $pname = $db->shownamefromidAlt("pname", "prj_project", "id IN(SELECT project FROM transport_entry WHERE id=$inv_id)");
        $spname = $db->shownamefromidAlt("spname", "prj_subproject", "id IN(SELECT subproj FROM transport_entry WHERE id=$inv_id)");
    }

    if ($hed == 2) { ?>
        <div class="col-md-8" style="padding:0px;">
            <div class="form-group">
                <label for="prjname">Project Name</label>
                <input type="text" name="prjname" id="prjname" value="<?= $pname ?>" class="form-control" readonly>
                <input type="hidden" name="prj_id" id="prj_id" value="<?= $prj_id ?>" class="form-control">
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="jon">Job Request No</label>
                <input type="text" name="jon" id="jon" value="<?= $jon ?>" class="form-control" readonly>
                <input type="hidden" name="joborder_id" id="joborder_id" value="<?= $joborder_id ?>" class="form-control">
            </div>
        </div>
    <?php } else if ($hed == 3) { ?>
        <div class="col-md-6" style="padding:0px;">
            <div class="form-group">
                <label for="prjname">Project Name</label>
                <input type="text" name="prjname" id="prjname" value="<?= $pname ?>" class="form-control" readonly>
                <input type="hidden" name="prj_id" id="prj_id" value="<?= $prj_id ?>" class="form-control">
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="prjname">Sub Project</label>
                <input type="text" name="spname" id="spname" value="<?= $spname ?>" class="form-control" readonly>
                <input type="hidden" name="sub_prj_id" id="sub_prj_id" value="<?= $sub_prj_id ?>" class="form-control">
            </div>
        </div>
    <?php }
} else if ($action == "getUserMatDtl") {
    $invno = $_GET['invno'];
    $hed = $_GET['hed'];
    $dn_type = $_GET['dn_type'];
    if ($hed == 1) {
        $colspn = 12;
        if ($dn_type == 3) $colspn -= 5;
        $user_type_name = "Supplier";
        $sqq = $db->getRecordsfromDatabase("id AS mat_id,descp AS model_name, NULL AS bm, NULL AS sub_model_name, hsn, uom,qty_actual AS qty, rate, total AS amount, igst, cgst, sgst, totl AS total_amt", "fin_inv_proc_meterial", "inv_supplier_id=$invno", "id DESC", "");
    } else if ($hed == 2) {
        $colspn = 11;
        if ($dn_type == 3) $colspn -= 4;
        $user_type_name = "Vendor";
        $sqq = $db->getRecordsfromDatabase("a.subproj AS mat_id,b.spname AS model_name, a.bm, c.sub_bms AS sub_model_name, NULL AS hsn, NULL AS uom,a.qty, a.rt AS rate, a.amnt AS amount, a.igst, a.cgst, a.sgst, a.totl AS total_amt", "fin_voucher_details a LEFT JOIN prj_subproject b ON a.subproj=b.id LEFT JOIN prj_sub_bms c ON a.bm=c.id", "a.voucher_id=$invno", "a.id DESC", "");
    } else if ($hed == 3) {
        $colspn = 11;
        if ($dn_type == 3) $colspn -= 4;
        $user_type_name = "Transporter";
        $sqq = $db->getRecordsfromDatabase("a.transportig_charg AS mat_id,b.subtypenm AS model_name, NULL AS bm, NULL AS sub_model_name, a.hsn, NULL AS uom,a.qty, a.rt AS rate, a.amnt AS amount, a.igst, a.cgst, a.sgst, a.totalamnt AS total_amt", "transport_details a LEFT JOIN fin_grouping_subtype b ON a.transportig_charg=b.id", "a.trans_inv_id=$invno", "a.id DESC", "");
    }

    $is_debitnote_pending = $db->shownamefromidAlt("id", "debit_notes", "inv_id=$invno AND user_type=$hed AND (status=-1 OR status=2) LIMIT 1");
    //$po_id = $_GET['po_id'];
    if ($is_debitnote_pending == 0) $is_debitnote_pending = '';

    ?>
    <style type="text/css">
        .alright {
            text-align: right;
        }
    </style>
    <div class="col-md-12" style="padding:0px;">
        <div class="table-responsive">
            <table id="aptbl" width="100%" class="table table-bordered" border="1">
                <tr class="info">

                    <?php if ($dn_type == 3) { ?>
                        <th width="22%" style="text-align:center;">PARTICULARS</th>
                        <th width="5%" style="text-align:center;">HSN</th>
                    <?php } else { ?>
                        <th width="5%" style="text-align:center;">SL.</th>
                        <?php if ($hed == 1) { ?>
                            <th width="22%" style="text-align:center;">PARTICULARS</th>
                            <th width="5%" style="text-align:center;">UOM</th>
                            <th width="5%" style="text-align:center;">HSN</th>
                        <?php } else if ($hed == 2) { ?>
                            <th width="17%" style="text-align:center;">SUB PROJECT</th>
                            <th width="15%" style="text-align:center;">B.M</th>
                        <?php } else if ($hed == 3) { ?>
                            <th width="25%" style="text-align:center;">TRANSPORTING</th>
                            <th width="7%" style="text-align:center;">HSN</th>
                        <?php } ?>
                        <th width="7%" style="text-align:center;">QTY</th>
                        <th width="8%" style="text-align:center;">RATE</th>
                        <?php if ($dn_type == 1) { ?>
                            <th width="7%" style="text-align:center;">RETURNED</th>
                        <?php } else if ($dn_type == 2) { ?>
                            <th width="7%" style="text-align:center;">RATE DIFF</th>
                    <?php }
                    } ?>
                    <th width="9%" style="text-align:center;">AMOUNT</th>
                    <th width="8%" style="text-align:center;">IGST %</th>
                    <th width="7%" style="text-align:center;">CGST %</th>
                    <th width="7%" style="text-align:center;">SGST %</th>
                    <th width="10%" style="text-align:center;">TOTAL</th>
                </tr>
                <?php if ($dn_type == 3) {
                    /*while($rows = $sqq->fetch_object()){
                        $hsn=$rows->hsn;
                      }*/

                    if ($hed == 1) {
                        $igst = $db->shownamefromidAlt("igst", "fin_inv_proc_meterial", "inv_supplier_id=$invno LIMIT 1");
                    } else if ($hed == 2) {
                        $igst = $db->shownamefromidAlt("a.igst", "fin_voucher_details a LEFT JOIN prj_subproject b ON a.subproj=b.id LEFT JOIN prj_sub_bms c ON a.bm=c.id", "a.voucher_id=$invno LIMIT 1");
                    } else if ($hed == 3) {
                        $igst = $db->shownamefromidAlt("a.igst", "transport_details a LEFT JOIN fin_grouping_subtype b ON a.transportig_charg=b.id", "a.trans_inv_id=$invno LIMIT 1");
                    }
                    if ($igst > 0) $gsttype = 1;
                    else $gsttype = 2;
                    if ($gsttype != "") {
                        if ($gsttype == 1) {
                            $igt = 'disabled';
                            $csgt = '';
                        } else {
                            $csgt = 'disabled';
                            $igt = '';
                        }
                    }
                    $tot_qnt = 1; ?>
                    <td>
                        <select class="form-control" name="Particullars" id="Particullars">
                            <option value="">Select Discount Head</option>
                            <?php
                            $getbmsqr = mysqli_query($con, "SELECT id,subtypenm FROM fin_grouping_subtype WHERE status='1' AND lnkwith LIKE '%Indivisual%'");
                            while ($fthbms = mysqli_fetch_object($getbmsqr)) {
                                $subtypenm = $fthbms->subtypenm;
                                $subtypenm = ucwords(strtolower($subtypenm)); ?>
                                <option value="<?php echo $fthbms->id; ?>"><?= $subtypenm ?></option>
                            <?php } ?>
                        </select>
                    </td>
                    <td><input type="text" name="hsn" class="form-control"></td>
                    <td><input type="text" name="amnt" id="amnt" class="form-control" onkeyup="getcashdscntval()"></td>
                    <td>
                        <select name="igst" id="igst" class="form-control" <?= $csgt; ?> onchange="getcashdscntval()">
                            <option value="">Select</option>
                            <?php $sqs = mysqli_query($con, "select * from fin_gst_slab where taxtyp='Integrated' and iotyp='Input' and status='1'") or die(mysqli_error($con));
                            while ($rsm = mysqli_fetch_array($sqs)) {
                                $intstrate = $rsm['intstrate'];
                                $gstslab = $rsm['gstslab'];
                                $intstrate = (int)($intstrate);
                            ?><option value="<?php echo $intstrate; ?>"><?php echo $gstslab; ?></option><?php
                                                                                                    } ?>
                        </select>
                        <input type="hidden" name="igstamnt" id="igstamnt" class="form-control">
                    </td>
                    <td>
                        <select name="cgst" id="cgst" class="form-control" <?= $igt; ?> onchange="autosgst(),getcashdscntval()">
                            <option value="">Select</option>
                            <?php $sqs = mysqli_query($con, "select * from fin_gst_slab where taxtyp='Central' and iotyp='Input' and status='1'") or die(mysqli_error($con));
                            while ($rsm = mysqli_fetch_array($sqs)) {
                                $intstrate = $rsm['intstrate'];
                                $gstslab = $rsm['gstslab'];
                            ?><option value="<?php echo $intstrate; ?>"><?php echo $gstslab; ?></option>
                            <?php } ?>
                        </select>
                        <input type="hidden" name="cgstamnt" id="cgstamnt" class="form-control">
                    </td>
                    <td>
                        <select name="sgst" id="sgst" class="form-control" <?= $igt; ?> readonly style="pointer-events: none;">
                            <option value="">Select</option>
                            <?php $sqs = mysqli_query($con, "select * from fin_gst_slab where taxtyp='State' and iotyp='Input' and status='1'") or die(mysqli_error($con));
                            while ($rsm = mysqli_fetch_array($sqs)) {
                                $intstrate = $rsm['intstrate'];
                                $gstslab = $rsm['gstslab'];
                            ?><option value="<?php echo $intstrate; ?>"><?php echo $gstslab; ?></option>
                            <?php } ?>
                        </select>
                        <input type="hidden" name="sgstamnt" id="sgstamnt" class="form-control">
                        <input type="hidden" name="gstamnt" id="gstamnt" class="form-control">
                    </td>
                    <td><input type="text" name="totalamnt" id="totalamnt" class="form-control" readonly></td>
                    <?php } else {
                    $cnt = 0;
                    $tot_qnt = 0;
                    $alltotl = 0;
                    while ($row = $sqq->fetch_object()) {
                        $cnt++;
                        $idm = $row->id;
                        $mat_id = $row->mat_id;
                        $bm = $row->bm;

                        if ($hed == 2) { //Vendor
                            $ret_qty = $db->shownamefromidAlt("SUM(ret_qty)", "debit_note_items", "debitnote_id IN(SELECT id FROM debit_notes WHERE inv_id=$invno AND status=1) AND sub_mat_id=$bm");
                        } else if ($hed == 1 || $hed == 3) { //supplier and transporter
                            $ret_qty = $db->shownamefromidAlt("SUM(ret_qty)", "debit_note_items", "debitnote_id IN(SELECT id FROM debit_notes WHERE inv_id=$invno AND status=1) AND mat_id=$mat_id");
                        }

                        //$inv_supplier_id = $row->inv_supplier_id;
                        $descp = $row->model_name;
                        $sub_model_name = $row->sub_model_name;
                        $hsn = $row->hsn;
                        $uom = $row->uom;
                        $qty_billed = $row->qty - $ret_qty;
                        $tot_qnt += $qty_billed;
                        if ($qty_billed == 0) $retqtystyle = "readonly";
                        else $retqtystyle = "";
                        $rate = $row->rate;
                        $total = $row->amount;
                        $igst = $row->igst;
                        $cgst = $row->cgst;
                        $sgst = $row->sgst;
                        $alltotl += $totl = $row->total_amt;
                    ?>
                        <tr>
                            <td>
                                <input type="text" name="sl" id="sl" readonly class="form-control" value="<?php echo $cnt; ?>">
                            </td>

                            <?php if ($hed == 1) { ?>
                                <td>
                                    <input type="text" readonly class="form-control" value="<?php echo $descp; ?>">
                                    <input type="hidden" name="Particullars[]" id="Particullars" value="<?= $mat_id ?>">
                                </td>
                                <td>
                                    <input type="text" name="uom[]" value="<?= $uom ?>" readonly class="form-control uom">
                                </td>
                                <td>
                                    <input type="text" name="hsn[]" value="<?= $hsn ?>" readonly class="form-control hsn">
                                </td>
                            <?php } else if ($hed == 2) { ?>
                                <td>
                                    <input type="text" readonly class="form-control" value="<?php echo $descp; ?>">
                                    <input type="hidden" name="Particullars[]" id="Particullars" value="<?= $mat_id ?>">
                                </td>
                                <td>
                                    <input type="text" readonly class="form-control" value="<?= $sub_model_name ?>">
                                    <input type="hidden" name="submodel[]" value="<?= $bm ?>">
                                </td>
                            <?php } else if ($hed == 3) { ?>
                                <td>
                                    <input type="text" readonly class="form-control" value="<?php echo $descp; ?>">
                                    <input type="hidden" name="Particullars[]" id="Particullars" value="<?= $mat_id ?>">
                                </td>
                                <td>
                                    <input type="text" name="hsn[]" value="<?= $hsn ?>" readonly class="form-control hsn">
                                </td>
                            <?php } ?>
                            <td>
                                <input type="text" name="qty[]" class="form-control qty" readonly required value="<?= $qty_billed ?>">
                            </td>
                            <td><input type="text" name="rt[]" class="form-control rt" readonly required value="<?= $rate ?>"></td>
                            <?php if ($dn_type == 1) { ?>
                                <td>
                                    <input type="text" name="return[]" <?= $retqtystyle ?> class="form-control return" value="0" onkeyup="getValues2(this)" onkeypress="return event.charCode >= 46 && event.charCode <= 57">
                                </td>
                            <?php } else if ($dn_type == 2) { ?>
                                <td>
                                    <input type="text" name="rt_diff[]" <?= $retqtystyle ?> class="form-control rt_diff" value="0" onkeyup="getRtDiffValues()" onkeypress="return event.charCode >= 46 && event.charCode <= 57">
                                </td>
                            <?php } ?>
                            <td><input type="text" name="amnt[]" class="form-control amnt alright" readonly></td>
                            <td>
                                <input type="text" name="igst[]" readonly class="form-control igst alright" value="<?php echo $igst; ?>">
                                <input type="hidden" name="igstamnt[]" class="form-control">
                            </td>
                            <td>
                                <input type="text" name="cgst[]" readonly class="form-control cgst alright" value="<?php echo $cgst; ?>">
                                <input type="hidden" name="cgstamnt[]" class="form-control">
                            </td>
                            <td>
                                <input type="text" name="sgst[]" readonly class="form-control sgst alright" value="<?php echo $sgst; ?>">
                                <input type="hidden" name="sgstamnt[]" class="form-control">
                                <input type="hidden" name="gstamnt[]" class="form-control">
                            </td>
                            <td><input type="text" name="totalamnt[]" class="form-control totalamnt alright" readonly></td>
                        </tr>
                <?php
                    }
                }
                ?>
                <?php if ($tot_qnt > 0 && $is_debitnote_pending == "") { ?>
                    <!-- <table width="100%" class="table table-bordered" border="1"> -->
                    <tr>
                        <td colspan="<?= $colspn - 1 ?>" align="right" style="padding-top: 15px;"><strong>GRAND TOTAL</strong></td>
                        <td align="right">
                            <?php if ($dn_type == 3) { ?>
                                <input type="text" readonly class="form-control alright" name="tam" id="tam" value="<?= $alltotl ?>">
                            <?php } else { ?>
                                <input type="text" readonly class="form-control alright" name="tam" id="tam">
                            <?php } ?>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="<?= $colspn ?>">
                            <div class="form-group">
                                <label for="descpp">Narration.</label>
                                <textarea name="descpp" id="descpp" class="form-control"></textarea>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="<?= $colspn ?>" align="right">
                            <div class="form-group">
                                <input type="submit" name="submit" id="submit" value="SUBMIT" class="btn btn-primary btn-md mr-2" style="font-weight: 600;">
                            </div>
                        </td>
                    </tr>
                    <!-- </table> -->
                <?php } else if ($is_debitnote_pending > 0) { ?>
                    <!-- <table width="100%" class="table table-bordered" border="1"> -->
                    <tr>
                        <td colspan="<?= $colspn ?>" align="center">
                            <strong style="color:brown;">! Previous Debit Notes are Pending.</strong>
                        </td>
                    </tr>
                    <!-- </table> -->
                <?php } ?>
            </table>

        </div>
    </div>
    <script>
        function getValues2(itm) {
            var cu_retqty = $(itm).val();
            var cu_leftqty = $(itm).parent().parent().find('input.qty').val();
            if (Number(cu_retqty) > Number(cu_leftqty)) {
                $("#errormsg").html("! Please Enter a Valid Quantity to be Returned.");
                $("#errordiv").show();
                $(itm).val(0);
                $(itm).focus();
            } else {
                $("#errormsg").html("");
                $("#errordiv").hide();
            }
            getValues();
        }

        function getValues() {
            var returns = 0;
            var rate = 0;
            var igsts = 0;
            var cgsts = 0;
            var sgsts = 0;
            var igval = 0;
            var cgval = 0;
            var sgval = 0;
            var gsttot = 0;
            var gdtot = 0;
            var amnts = 0;
            var tams = 0;
            var obj = document.getElementsByTagName("*");
            var tams = 0;
            for (var i = 0; i < obj.length; i++) {
                if (obj[i].name == "rt[]") {
                    var rate = obj[i].value;
                }

                if (obj[i].name == "return[]") {
                    var returns = obj[i].value;
                }

                if (obj[i].name == "amnt[]") {
                    if (returns > 0 && rate > 0) {
                        obj[i].value = (returns * rate).toFixed(2);
                        var amnts = obj[i].value;
                    } else {
                        obj[i].value = 0;
                    }
                }

                if (obj[i].name == "igst[]") {
                    var igsts = obj[i].value;
                }

                if (obj[i].name == "cgst[]") {
                    var cgsts = obj[i].value;
                }

                if (obj[i].name == "sgst[]") {
                    var sgsts = obj[i].value;
                }
                if (obj[i].name == "igstamnt[]") {
                    var igval = (parseFloat(amnts) * parseFloat(igsts)) / 100;
                    if (returns > 0 && igval > 0) {
                        obj[i].value = igval;
                    } else {
                        obj[i].value = 0;
                    }
                }
                if (obj[i].name == "cgstamnt[]") {
                    var cgval = (parseFloat(amnts) * parseFloat(cgsts)) / 100;
                    if (returns > 0 && cgval > 0) {
                        obj[i].value = cgval;
                    } else {
                        obj[i].value = 0;
                    }
                }

                if (obj[i].name == "sgstamnt[]") {
                    var sgval = (parseFloat(amnts) * parseFloat(sgsts)) / 100;
                    if (returns > 0 && sgval > 0) {
                        obj[i].value = sgval;
                    } else {
                        obj[i].value = 0;
                    }
                }

                if (obj[i].name == "gstamnt[]") {
                    var gsttot = (parseFloat(igval) + parseFloat(cgval) + parseFloat(sgval));
                    if (returns > 0 && gsttot > 0) {
                        obj[i].value = gsttot;
                    } else {
                        obj[i].value = 0;
                    }
                }
                if (obj[i].name == "totalamnt[]") {
                    var gdtot = (parseFloat(gsttot) + parseFloat(amnts));
                    if (returns > 0 && gdtot > 0) {
                        obj[i].value = gdtot.toFixed(2);
                        tams += gdtot;
                    } else {
                        obj[i].value = 0;
                    }
                }
            }
            document.getElementById('tam').value = tams.toFixed(2);

            //tams = tams + gdtot;
            //document.getElementById('tam').value = tams;

        }

        function getRtDiffValues() {
            var returns = 0;
            var rate = 0;
            var igsts = 0;
            var cgsts = 0;
            var sgsts = 0;
            var igval = 0;
            var cgval = 0;
            var sgval = 0;
            var gsttot = 0;
            var gdtot = 0;
            var amnts = 0;
            var tams = 0;
            var obj = document.getElementsByTagName("*");
            var tams = 0;
            for (var i = 0; i < obj.length; i++) {
                if (obj[i].name == "rt_diff[]") {
                    var rate = obj[i].value;
                }

                if (obj[i].name == "qty[]") {
                    var returns = obj[i].value;
                }

                if (obj[i].name == "amnt[]") {
                    if (returns > 0 && rate > 0) {
                        obj[i].value = (returns * rate).toFixed(2);
                        var amnts = obj[i].value;
                    } else {
                        obj[i].value = amnts = 0;
                    }
                }

                if (obj[i].name == "igst[]") {
                    var igsts = obj[i].value;
                }

                if (obj[i].name == "cgst[]") {
                    var cgsts = obj[i].value;
                }

                if (obj[i].name == "sgst[]") {
                    var sgsts = obj[i].value;
                }
                if (obj[i].name == "igstamnt[]") {
                    var igval = (parseFloat(amnts) * parseFloat(igsts)) / 100;
                    if (returns > 0 && igval > 0) {
                        obj[i].value = igval;
                    } else {
                        obj[i].value = 0;
                    }
                }
                if (obj[i].name == "cgstamnt[]") {
                    var cgval = (parseFloat(amnts) * parseFloat(cgsts)) / 100;
                    if (returns > 0 && cgval > 0) {
                        obj[i].value = cgval;
                    } else {
                        obj[i].value = 0;
                    }
                }

                if (obj[i].name == "sgstamnt[]") {
                    var sgval = (parseFloat(amnts) * parseFloat(sgsts)) / 100;
                    if (returns > 0 && sgval > 0) {
                        obj[i].value = sgval;
                    } else {
                        obj[i].value = 0;
                    }
                }

                if (obj[i].name == "gstamnt[]") {
                    var gsttot = (parseFloat(igval) + parseFloat(cgval) + parseFloat(sgval));
                    if (returns > 0 && gsttot > 0) {
                        obj[i].value = gsttot;
                    } else {
                        obj[i].value = 0;
                    }
                }
                if (obj[i].name == "totalamnt[]") {
                    var gdtot = (parseFloat(gsttot) + parseFloat(amnts));
                    if (returns > 0 && gdtot > 0) {
                        obj[i].value = gdtot.toFixed(2);
                        tams += gdtot;
                    } else {
                        obj[i].value = 0;
                    }
                }
            }
            document.getElementById('tam').value = tams.toFixed(2);

            //tams = tams + gdtot;
            //document.getElementById('tam').value = tams;

        }

        function autosgst() {
            var cgst = $("#cgst").val();
            $("#sgst").val(cgst);
        }

        function getcashdscntval() {
            //debugger
            var amnt = $("#amnt").val();
            var igst = $("#igst").val();
            var cgst = $("#cgst").val();
            var sgst = $("#sgst").val();
            var gstamt = 0;
            var totamnt = 0;
            if (igst > 0) {
                gstamt = (parseFloat(igst) * parseFloat(amnt)) / 100;
                $("#igstamnt").val(gstamt);
            } else if (cgst > 0) {
                gstamt = ((parseFloat(cgst) * parseFloat(amnt)) / 100) * 2;
                $("#cgstamnt").val(gstamt);
                $("#sgstamnt").val(gstamt);
            }

            $("#gstamnt").val(gstamt);
            //console.log("gstamt="+gstamt);
            totamnt = parseFloat(amnt) + parseFloat(gstamt);
            $("#totalamnt").val(totamnt.toFixed(2));
            $("#tam").val(totamnt.toFixed(2));
        }

        $(document).ready(function() {
            $("#submit").click(function() {
                var dn_type = $("#dn_type").val();
                var org = $("#org").val();
                var ddt = $("#ddt").val();
                var hed = $("#hed").val();
                var nm = $("#nm").val();
                var st = $("#st").val();
                var invno = $("#invno").val();
                var cn_no = $("#cn_no").val();
                var descpp = $("#descpp").val();
                var isqntydefined = 0;
                var isretqntinvalid = 0;
                var isrtdiffdefined = 0;
                var isrtdiffinvalid = 0;

                if (dn_type == '') {
                    $("#errormsg").html("! Please Select Type");
                    $("#errordiv").show();
                    $("#dn_type").focus();
                    return false;
                } else if (org == '') {
                    $("#errormsg").html("! Please Select Organization");
                    $("#errordiv").show();
                    $("#org").focus();
                    return false;
                } else if (ddt == '') {
                    $("#errormsg").html("! Please Select Date");
                    $("#errordiv").show();
                    $("#ddt").focus();
                    return false;
                } else if (hed == '') {
                    $("#errormsg").html("! Please Select Head");
                    $("#errordiv").show();
                    $("#hed").focus();
                    return false;
                } else if (hed != 1 && hed != 2 && hed != 3) {
                    $("#errormsg").html("! This Head is Under maintenance. Please Select another Head.");
                    $("#errordiv").show();
                    $("#hed").focus();
                    return false;
                } else if (nm == '') {
                    $("#errormsg").html("! Please Select Customer/Company");
                    $("#errordiv").show();
                    $("#nm").focus();
                    return false;
                } else if (invno == '') {
                    $("#errormsg").html("! Please Select Invoice");
                    $("#errordiv").show();
                    $("#invno").focus();
                    return false;
                } else if (cn_no == '') {
                    $("#errormsg").html("! Please Enter Credit Note No.");
                    $("#errordiv").show();
                    $("#cn_no").focus();
                    return false;
                } else if (st == '') {
                    $("#errormsg").html("! Please Select State Name");
                    $("#errordiv").show();
                    $("#st").focus();
                    return false;
                }

                if (dn_type == 1) {
                    $(".return").each(function(item) {
                        var leftqty = $(this).parent().parent().find('input.qty').val();
                        if ($(this).val() > 0) {
                            isqntydefined = isqntydefined + 1;
                        } else {
                            $(this).focus();
                        }
                        if (leftqty < Number($(this).val())) {
                            $(this).focus();
                            isretqntinvalid = isretqntinvalid + 1;
                        }
                    });
                } else if (dn_type == 2) { //rate diff
                    $(".rt_diff").each(function(item) {
                        var rt = $(this).parent().parent().find('input.rt').val();
                        if ($(this).val() > 0) {
                            isrtdiffdefined = isrtdiffdefined + 1;
                        } else {
                            $(this).focus();
                        }
                        if (rt <= Number($(this).val())) {
                            $(this).focus();
                            isrtdiffinvalid = isrtdiffinvalid + 1;
                        }
                    });
                } else if (dn_type == 3) { //cash discount
                    var Particullars = $("#Particullars").val();
                    var amnt = $("#amnt").val();
                    // var iscashdispartempty=0;
                    // var iscashdisamtempty=0;
                    if (Particullars == "") {
                        //iscashdispartempty=iscashdispartempty+1;
                        $("#Particullars").focus();
                        $("#errormsg").html("! Please Select Particulars");
                        $("#errordiv").show();
                        return false;
                    } else if (amnt == "" || amnt == 0) {
                        //iscashdisamtempty=iscashdisamtempty+1;
                        $("#amnt").focus();
                        $("#errormsg").html("! Please Enter a Valid Amount.");
                        $("#errordiv").show();
                        return false;
                    }
                }

                if (dn_type == 1 && (isqntydefined == 0 || isretqntinvalid > 0)) {
                    $("#errormsg").html("! Please Enter a Valid Quantity to be Returned");
                    $("#errordiv").show();
                    //$(this).focus();
                    return false;
                } else if (dn_type == 2 && (isrtdiffdefined == 0 || isrtdiffinvalid > 0)) {
                    $("#errormsg").html("! Please Enter a Valid Rate Difference.");
                    $("#errordiv").show();
                    //$(this).focus();
                    return false;
                } else if (descpp == '') {
                    $("#errormsg").html("! Please Enter Narration");
                    $("#errordiv").show();
                    $("#descpp").focus();
                    return false;
                } else {
                    return true;
                }
            });
        });
    </script>

<?php
} else if ($action == "getUserOrgDtl") {
    $invno = $_GET['invno'];
    $hed = $_GET['hed'];
    $orgid = $_GET['orgid'];

    if ($hed == 1) {
        $po_no = $db->shownamefromidAlt("po_no", "fin_inv_proc_supplier", "id=$invno");
        $sid = $db->shownamefromidAlt("sid", "pur_address", "id IN(SELECT bill_addrss_id FROM prj_po_order WHERE po_no = '$po_no')");
        $gst_no = $db->shownamefromidAlt("gst_no", "pur_address", "id IN(SELECT bill_addrss_id FROM prj_po_order WHERE po_no = '$po_no')");
    } else if ($hed == 2) {
        $billstate = $db->shownamefromidAlt("billstate", "fin_voucher", "id=$invno");
        $compdtlqry = $db->getRecordsfromDatabase("id,sid,gst_no", "pur_address", "sid=$billstate AND org_id=$orgid AND addrss_type='Billing Address' AND status='1'", "", "");
        while ($compdtlrec = $compdtlqry->fetch_assoc()) {
            $cmpaddid = $compdtlrec['id'];
            $sid = $compdtlrec['sid'];
            $gst_no = $compdtlrec['gst_no'];
        }
    } else if ($hed == 3) {
        $billstate = $db->shownamefromidAlt("billstate", "transport_entry", "id=$invno");
        $compdtlqry = $db->getRecordsfromDatabase("id,sid,gst_no", "pur_address", "sid=$billstate AND org_id=$orgid AND addrss_type='Billing Address' AND status='1'", "", "");
        while ($compdtlrec = $compdtlqry->fetch_assoc()) {
            $cmpaddid = $compdtlrec['id'];
            $sid = $compdtlrec['sid'];
            $gst_no = $compdtlrec['gst_no'];
        }
    }
    //echo"sid=".$sid;
    $orgstatename = $db->shownamefromidAlt("sname", "prj_state", "id=$sid");
?>
    <div class="col-md-5" style="padding: 0px;">
        <div class="form-group">
            <label for="orgstate">Organisation State</label>
            <input type="text" class="form-control" readonly value="<?= $orgstatename ?>">
            <input type="hidden" name="compaddrid" value="<?= $cmpaddid ?>">
        </div>
    </div>
    <div class="col-md-7" style="padding-right: 0px;">
        <div class="form-group">
            <label for="orgstate">Organisation GST No.</label>
            <input type="text" class="form-control" readonly value="<?= $gst_no ?>">
        </div>
    </div>
<?php
} else if ($action == "debitnotedtl") {
    $debid = $_REQUEST['debid'];
    $srch_head = $_REQUEST['srch_head'];
    if ($srch_head == 1) $usertype_name = "Supplier";
    else if ($srch_head == 2) $usertype_name = "Vendor";
    else if ($srch_head == 3) $usertype_name = "Transporter";
    $creditqry = $db->getRecordsfromDatabase("*", "debit_note_items", "debitnote_id=$debid", "id DESC", "");
    $crednoteqry = $db->getRecordsfromDatabase("*", "debit_notes", "id=$debid AND user_type=$srch_head", "", "");
    $credcnt = $creditqry->num_rows;

    if ($credcnt > 0) {
        while ($crenoterec = $crednoteqry->fetch_assoc()) {
            $inv_id = $crenoterec['inv_id'];
            $cust_id = $crenoterec['user_id'];
            $dn_type = $crenoterec['dn_type'];
            $prj_id = $crenoterec['prj_id'];
            $sub_prj_id = $crenoterec['sub_prj_id'];
            $creditnote_no = $crenoterec['debit_note_no'];
            if ($creditnote_no == "") $cnno = "XXXXXXXXXXXX";
            else $cnno = $creditnote_no;
            $total_amt = $crenoterec['total_amt'];
            $total_amt_frmt = number_format((float)$total_amt, 2, '.', '');
            $narration = $crenoterec['narration'];
            $narr2 = $crenoterec['narr2'];
            $narr3 = $crenoterec['narr3'];
            $return_date = $crenoterec['return_date'];
            $to_org_id = $crenoterec['org_id'];
            $head_id = $crenoterec['user_type'];
            $status = $crenoterec['status'];
            $created_by = $crenoterec['created_by'];
            $format_return_date = date("d M Y", strtotime($return_date));
            if ($status == 1) {
                $stname = "Finally Approved";
                $ststyle = "success";
            } else if ($status == 2) {
                $stname = "Initially Approved";
                $ststyle = "success";
            } else if ($status == -1) {
                $stname = "! Pending";
                $ststyle = "warning";
            } else {
                $stname = "! Cancelled";
                $ststyle = "danger";
            }

            if ($dn_type == 1) $dbtpe = "Quantity Return";
            else if ($dn_type == 2) $dbtpe = "Rate difference";
            else if ($dn_type == 3) $dbtpe = "Cash Discount";

            //==============
            if ($srch_head == 1) {
                $compdtlqry2 = $db->getRecordsfromDatabase("supplier_name,supplier_address,sup_tin_no,bilstate", "prj_supplier", "id=$cust_id", "", "");
                while ($compdtlrec2 = $compdtlqry2->fetch_assoc()) {
                    $user_sid = $compdtlrec2['bilstate'];
                    $user_name = $compdtlrec2['supplier_name'];
                    $user_address = $compdtlrec2['supplier_address'];
                    $gstin = $compdtlrec2['sup_tin_no'];
                }
                $invoice_no = $db->shownamefromidAlt("challan_no", "fin_inv_proc_supplier", "id=$inv_id");
                $po_no = $db->shownamefromidAlt("po_no", "fin_inv_proc_supplier", "id=$inv_id");
                $billstate = $db->shownamefromidAlt("sid", "pur_address", "id IN(SELECT bill_addrss_id FROM prj_po_order WHERE po_no = '$po_no')");
                //$billstate=$db->shownamefromidAlt("billstate","fin_voucher","id=$inv_id");
            } else if ($srch_head == 2) {
                $compdtlqry2 = $db->getRecordsfromDatabase("vendor_name,vendor_address,tin_no,bilstate", "prj_vendor", "id=$cust_id", "", "");
                while ($compdtlrec2 = $compdtlqry2->fetch_assoc()) {
                    $user_sid = $compdtlrec2['bilstate'];
                    $user_name = $compdtlrec2['vendor_name'];
                    $user_address = $compdtlrec2['vendor_address'];
                    $gstin = $compdtlrec2['tin_no'];
                }
                $invoice_no = $db->shownamefromidAlt("invno", "fin_voucher", "id=$inv_id");
                $billstate = $db->shownamefromidAlt("billstate", "fin_voucher", "id=$inv_id");
            } else if ($srch_head == 3) {
                $compdtlqry2 = $db->getRecordsfromDatabase("transport_name,transport_address,gstin,bilstate", "prj_transport", "id=$cust_id", "", "");
                while ($compdtlrec2 = $compdtlqry2->fetch_assoc()) {
                    $user_sid = $compdtlrec2['bilstate'];
                    $user_name = $compdtlrec2['transport_name'];
                    $user_address = $compdtlrec2['transport_address'];
                    $gstin = $compdtlrec2['gstin'];
                }
                $invoice_no = $db->shownamefromidAlt("invno", "transport_entry", "id=$inv_id");
                $billstate = $db->shownamefromidAlt("billstate", "transport_entry", "id=$inv_id");
                //$prjname=$db->shownamefromidAlt("pname","prj_project","id=$prj_id");
                //$prjname=ucwords(strtolower($prjname));
                $subprjname = $db->shownamefromidAlt("spname", "prj_subproject", "id=$sub_prj_id");
                $subprjname = ucwords(strtolower($subprjname));
            }

            $compdtlqry = $db->getRecordsfromDatabase("sid,addrs_1,addrs_2,addrs_3,gst_no", "pur_address", "sid=$billstate AND org_id=$to_org_id AND addrss_type='Billing Address' AND status='1'", "", "");
            $orgadd = array();
            while ($compdtlrec = $compdtlqry->fetch_assoc()) {
                $sid = $compdtlrec['sid'];
                $gst_no = $compdtlrec['gst_no'];
                $orgadd[] = $compdtlrec['addrs_1'];
                $orgadd[] = $compdtlrec['addrs_2'];
                $orgadd[] = $compdtlrec['addrs_3'];
            }
            $orgstatename = $db->shownamefromidAlt("sname", "prj_state", "id=$sid");
            $orgadd = array_filter($orgadd);
            $orgaddress = implode(',', $orgadd);

            $fullname = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$created_by");
            $user_state = $db->shownamefromidAlt("sname", "prj_state", "id=$user_sid");
            $organisation = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$to_org_id");
            //==============

        }
    } ?>
    <style type='text/css'>
        .addrs {
            width: 30%;
            word-wrap: break-word;
            vertical-align: top;
        }
    </style>
    <div class="row" style="padding:5px 0px;">
        <div class="col-md-12" style="padding:0px;">
            <!-- <div class="alert alert-<?= $ststyle ?>" align="center" style="padding:5px !important;font-size: 14px;margin-bottom:10px;">
            <strong><?= $stname ?></strong>
        </div> -->
            <div class="col-md-9" align="right">
                <form method="POST" action="pdfdownload2.php">
                    <input type="hidden" name="action" value="vDbnDtl">
                    <input type="hidden" name="dn_type" value="<?= $dn_type ?>">
                    <input type="hidden" name="usrtype" value="<?= $srch_head ?>">
                    <input type="hidden" name="debid" value="<?= $debid ?>">
                    <input type="hidden" name="inv_id" value="<?= $inv_id ?>">
                    <button type="submit" class="btn btn-primary" style="font-weight:600">PDF Download</button>
                </form>
            </div>
            <div class="col-md-2" align="right">
                <form method="POST" action="excelexport.php">
                    <input type="hidden" name="action" value="vDbnDtl">
                    <input type="hidden" name="dn_type" value="<?= $dn_type ?>">
                    <input type="hidden" name="usrtype" value="<?= $srch_head ?>">
                    <input type="hidden" name="debid" value="<?= $debid ?>">
                    <input type="hidden" name="inv_id" value="<?= $inv_id ?>">
                    <button type="submit" class="btn btn-warning" style="font-weight:600">Export to Excel</button>
                </form>
            </div>
            <div class="col-md-1" align="right" style="padding-left:0px;">
                <button onclick="printit()" class="btn btn-primary" style="font-weight:600">Print</button>
            </div>
        </div>
    </div>

    <div class="panel panel-success" style="margin-bottom:10px;" id="divtoprint">
        <!-- <div class="panel-heading"><strong>Credit Note Details</div> -->
        <div class="panel-body" style="padding:5px;">
            <table width="100%" class="table table-bordered" style="margin-bottom:2px;">
                <tr>
                    <td colspan="3"><strong>Debit Note (<?= $dbtpe ?>) Details</strong></td>
                </tr>
                <tr>
                    <td>
                        <strong>Debit Note No : </strong><?= $cnno ?><br>
                        <!-- <strong>Head : </strong><?= $usertype_name ?><br> -->
                        <strong>Invoice No : </strong><?= $invoice_no ?><br>
                        <!-- <strong>Challan No : </strong><?= $challan_no ?><br> -->
                        <strong>Return Date : </strong><?= $format_return_date ?><br>
                        <strong>Entered By : </strong><?= $fullname ?><br>
                        <!-- <strong>Project : </strong><?= $prjname ?><br> -->
                        <?php if ($srch_head == 3) { ?><strong>Sub Project : </strong><?= $subprjname ?><?php } ?>
                    </td>
                    <td class="addrs">
                        <strong>Organisation</strong><br>
                        <?= $organisation ?><br>
                        <?= $orgaddress ?><br>
                        <!-- <?= $orgstatename ?><br> -->
                        <strong>GST No : </strong><?= $gst_no ?>
                    </td>
                    <td class="addrs">
                        <strong><?= $usertype_name ?></strong><br>
                        <?= $user_name ?><br>
                        <?= $user_address ?><br>
                        <!-- <?= $user_state ?><br> -->
                        <strong>GST No : </strong><?= $gstin ?>
                    </td>

                </tr>
            </table>
            <table width="100%" class="table table-bordered" style="margin-bottom:2px;">
                <thead>
                    <tr class="success">
                        <?php if ($dn_type == 3) { ?>
                            <th width="35%" align="center">Particulars</th>
                            <th width="10%" align="center">HSN</th>
                        <?php } else { ?>
                            <th width="5%" align="center">S/N</th>
                            <?php if ($srch_head == 1) { ?>
                                <th width="15%" align="center">Particulars</th>
                                <th width="7%" align="center">HSN</th>
                                <th width="7%" align="center">UOM</th>
                            <?php } else if ($srch_head == 2) { ?>
                                <th width="15%" align="center">Sub Project</th>
                                <th width="14%" align="center">B.M.</th>
                            <?php } else if ($srch_head == 3) { ?>
                                <th width="20%" align="center">Transporting</th>
                                <th width="9%" align="center">HSN</th>
                            <?php }
                            if ($dn_type == 1) { ?>
                                <th width="8%" class="alright">Quantity Returned</th>
                                <th width="8%" class="alright">Rate per Quantity</th>
                            <?php } else if ($dn_type == 2) { ?>
                                <th width="8%" class="alright">Quantity</th>
                                <th width="8%" class="alright">Rate Difference</th>
                            <?php } ?>
                        <?php } ?>
                        <th width="10%" class="alright">Taxable Value</th>
                        <th width="10%" class="alright">IGST</th>
                        <th width="10%" class="alright">CGST</th>
                        <th width="10%" class="alright">SGST</th>
                        <th width="10%" class="alright">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sl = 0;
                    $tot_qnt = 0;

                    if ($credcnt > 0) {
                        $tot_taxable = 0;
                        $tot_igst = 0;
                        $tot_cgst = 0;
                        $tot_sgst = 0;
                        while ($creditrec = $creditqry->fetch_assoc()) {
                            $id = $creditrec['id'];
                            $creditnote_id = $creditrec['debitnote_id'];
                            $mat_id = $creditrec['mat_id'];

                            if ($dn_type == 3) {
                                $colsppn = 7;
                                $model_name = $db->shownamefromidAlt("subtypenm", "fin_grouping_subtype", "id=$mat_id");
                                $hsn = $creditrec['hsn'];
                            } else {
                                if ($srch_head == 1) {
                                    $colsppn = 11;
                                    $model_name = $db->shownamefromidAlt("descp", "fin_inv_proc_meterial", "id=$mat_id");
                                    $hsn = $creditrec['hsn'];
                                    $uom = $creditrec['uom'];
                                } else if ($srch_head == 2) {
                                    $colsppn = 10;
                                    $sub_mat_id = $creditrec['sub_mat_id'];
                                    $model_name = $db->shownamefromidAlt("spname", "prj_subproject", "id=$mat_id");
                                    $sub_model_name = $db->shownamefromidAlt("sub_bms", "prj_sub_bms", "id=$sub_mat_id");
                                } else if ($srch_head == 3) {
                                    $colsppn = 10;
                                    $model_name = $db->shownamefromidAlt("subtypenm", "fin_grouping_subtype", "id=$mat_id");
                                    $hsn = $creditrec['hsn'];
                                }
                                if ($dn_type == 1) {
                                    $ret_qty = $creditrec['ret_qty'];
                                    $rate_per_qty = $creditrec['rate_per_qty'];
                                } else if ($dn_type == 2) {
                                    $qty = $creditrec['qty'];
                                    $rt_diff = $creditrec['rt_diff'];
                                }
                            }

                            $model_name = ucwords(strtolower($model_name));
                            //$uom=$db->shownamefromidAlt("uom","crmwtp_po_items","po_id=$po_id AND material_id=$mat_id");
                            //$hsn=$db->shownamefromidAlt("hsn","crmwtp_po_items","po_id=$po_id AND material_id=$mat_id");
                            //$rate=$db->shownamefromidAlt("rate","crmwtp_po_items","id=$po_id");

                            $ret_qty = $creditrec['ret_qty'];
                            $rate_per_qty = $creditrec['rate_per_qty'];
                            $tot_taxable += $ret_qty_amt = $creditrec['ret_qty_amt'];
                            $igst = $creditrec['igst'];
                            if ($igst > 0) {
                                $igst_amnt = ($igst / 100) * $ret_qty_amt;
                                $tot_igst += $igst_amnt = number_format((float)$igst_amnt, 2, '.', '');
                            } else $igst_amnt = '0.00';
                            $cgst = $creditrec['cgst'];
                            if ($cgst > 0) {
                                $cgst_amnt = ($cgst / 100) * $ret_qty_amt;
                                $tot_cgst += $cgst_amnt = number_format((float)$cgst_amnt, 2, '.', '');
                            } else $cgst_amnt = '0.00';
                            $sgst = $creditrec['sgst'];
                            if ($sgst > 0) {
                                $sgst_amnt = ($sgst / 100) * $ret_qty_amt;
                                $tot_sgst += $sgst_amnt = number_format((float)$sgst_amnt, 2, '.', '');
                            } else $sgst_amnt = '0.00';
                            $total = $creditrec['total'];
                            $tot_qnt += $total;
                            $sl++;
                    ?>
                            <tr>
                                <?php if ($dn_type == 3) { ?>
                                    <td><?= $model_name ?></td>
                                    <td><?= $hsn ?></td>
                                <?php } else { ?>
                                    <td><?= $sl ?></td>
                                    <td><?= $model_name ?></td>
                                    <?php if ($srch_head == 2) { ?>
                                        <td><?= $sub_model_name ?></td>
                                    <?php } else if ($srch_head == 1 || $srch_head == 3) { ?>
                                        <td><?= $hsn ?></td>
                                    <?php }
                                    if ($srch_head == 1) { ?>
                                        <td><?= $uom ?></td>
                                    <?php }
                                    if ($dn_type == 1) { ?>
                                        <td class="alright"><?= $ret_qty ?></td>
                                        <td class="alright">&#8377;<?= $rate_per_qty ?></td>
                                    <?php } else if ($dn_type == 2) { ?>
                                        <td class="alright"><?= $qty ?></td>
                                        <td class="alright">&#8377;<?= $rt_diff ?></td>
                                    <?php } ?>
                                <?php } ?>
                                <td class="alright">&#8377;<?= $ret_qty_amt ?></td>
                                <td class="alright">
                                    &#8377;<?php if ($igst > 0) echo $igst_amnt . "<br>@" . (int)$igst . "%";
                                            else echo $igst; ?>
                                </td>
                                <td class="alright">
                                    &#8377;<?php if ($cgst > 0) echo $cgst_amnt . "<br>@" . (int)$cgst . "%";
                                            else echo $cgst; ?>
                                </td>
                                <td class="alright">
                                    &#8377;<?php if ($sgst > 0) echo $sgst_amnt . "<br>@" . (int)$sgst . "%";
                                            else echo $sgst; ?>
                                </td>
                                <td class="alright">&#8377;<?= $total ?></td>
                            </tr>
                        <?php
                        }
                        $tot_gst = $tot_igst + $tot_cgst + $tot_sgst;
                        $tot_taxable = number_format((float)$tot_taxable, 2, '.', '');
                        $tot_igst = number_format((float)$tot_igst, 2, '.', '');
                        $tot_cgst = number_format((float)$tot_cgst, 2, '.', '');
                        $tot_sgst = number_format((float)$tot_sgst, 2, '.', '');
                        $tot_qnt_frmt = number_format((float)$tot_qnt, 2, '.', '');
                        $tot_gst = number_format((float)$tot_gst, 2, '.', '');
                        ?>
                        <tr>
                            <td colspan="<?= $colsppn - 5 ?>" class="alright"><strong>Total</strong></td>
                            <td class="alright"><strong>&#8377;<?= $tot_taxable ?></strong></td>
                            <td class="alright"><strong>&#8377;<?= $tot_igst ?></strong></td>
                            <td class="alright"><strong>&#8377;<?= $tot_cgst ?></strong></td>
                            <td class="alright"><strong>&#8377;<?= $tot_sgst ?></strong></td>
                            <td class="alright"><strong>&#8377;<?= $tot_qnt_frmt ?></strong></td>
                        </tr>
                        <tr>
                            <td colspan="<?= $colsppn - 1 ?>" class="alright"><strong>Total Taxable</strong></td>
                            <td class="alright"><strong>&#8377;<?= $tot_taxable ?></strong></td>
                        </tr>
                        <tr>
                            <td colspan="<?= $colsppn - 1 ?>" class="alright"><strong>Total GST</strong></td>
                            <td class="alright"><strong>&#8377;<?= $tot_gst ?></strong></td>
                        </tr>
                        <tr>
                            <td colspan="<?= $colsppn - 1 ?>" class="alright"><strong>Total Amount</strong></td>
                            <td class="alright"><strong>&#8377;<?= $tot_qnt_frmt ?></strong></td>
                        </tr>
                        <tr>
                            <td colspan="<?= $colsppn ?>"><strong>Narration : </strong><?= $narration ?></td>
                        </tr>
                        <?php if ($status == 1) { ?>
                            <tr>
                                <td colspan="<?= $colsppn ?>"><strong>Narration 2 : </strong><?= $narr2 ?></td>
                            </tr>
                            <tr>
                                <td colspan="<?= $colsppn ?>"><strong>Narration 3 : </strong><?= $narr3 ?></td>
                            </tr>
                        <?php } else if ($status == 2) { ?>
                            <tr>
                                <td colspan="<?= $colsppn ?>"><strong>Narration 2 : </strong><?= $narr2 ?></td>
                            </tr>
                        <?php } ?>
                        <tr>
                            <td colspan="<?= $colsppn ?>">
                                <div class="alert alert-<?= $ststyle ?>" align="center" style="padding:5px !important;font-size: 12px;margin-bottom:0;">
                                    <strong><?= $stname ?></strong>
                                </div>
                            </td>
                        </tr>
                        <?php if ($status == -1 && $_SESSION['ERP_SESS_ID'] == 43) { //Samarendra 
                        ?>
                            <tr class="noprint">
                                <td colspan="<?= $colsppn ?>">
                                    <form name="apprform" method="POST">
                                        <div class="form-group">
                                            <label for="narr2">Narration 2</label>
                                            <textarea name="narr2" id="narr2" class="form-control"></textarea>
                                        </div>
                                        <div class="form-group" style="padding:0px;">
                                            <div class="col-md-8">
                                                <div id="errordiv" style="display:none;">
                                                    <strong style="color:red;font-size: 12px;" id="errormsg"></strong>
                                                </div>
                                            </div>
                                            <div class="col-md-2" align="right" style="padding: 0px;">
                                                <input type="button" class="btn btn-danger" style="font-weight:600;" name="cnclDN" value="Cancel" onclick="approveDebitnote(<?= $debid ?>,<?= $srch_head ?>,<?= $status ?>,3)">
                                            </div>
                                            <div class="col-md-2" align="right" style="padding: 0px;">
                                                <input type="button" class="btn btn-success" style="font-weight:600;" name="approveDN" value="Initial Approve" onclick="approveDebitnote(<?= $debid ?>,<?= $srch_head ?>,<?= $status ?>,2)">
                                            </div>
                                        </div>
                                    </form>
                                </td>
                            </tr>
                        <?php } else if ($status == 2 && $_SESSION['ERP_SESS_ID'] == 13) { //aurobindam 
                        ?>
                            <tr class="noprint">
                                <td colspan="<?= $colsppn ?>">
                                    <form name="apprform" method="POST">
                                        <div class="form-group">
                                            <label for="narr2">Narration 3</label>
                                            <textarea name="narr3" id="narr3" class="form-control"></textarea>
                                        </div>
                                        <div class="form-group" style="padding:0px;">
                                            <div class="col-md-8">
                                                <div id="errordiv" style="display:none;">
                                                    <strong style="color:red;font-size: 12px;" id="errormsg"></strong>
                                                </div>
                                            </div>
                                            <div class="col-md-2" align="right" style="padding: 0px;">
                                                <input type="button" class="btn btn-danger" style="font-weight:600;" name="cnclDN" value="Cancel" onclick="approveDebitnote(<?= $debid ?>,<?= $srch_head ?>,<?= $status ?>,3)">
                                            </div>
                                            <div class="col-md-2" align="right" style="padding: 0px;">
                                                <input type="button" class="btn btn-success" style="font-weight:600;" name="approveDN" value="Final Approve" onclick="approveDebitnote(<?= $debid ?>,<?= $srch_head ?>,<?= $status ?>,1)">
                                            </div>
                                        </div>
                                    </form>
                                </td>
                            </tr>
                        <?php }
                    } else { ?>
                        <tr>
                            <td colspan="<?= $colsppn ?>" align="center">
                                <strong style="color:red;">! No Record Found</strong>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
    <script type="text/javascript">
        function printit() {
            var divToPrint = document.getElementById('divtoprint');
            var newWin = window.open('', 'Print-Window');
            newWin.document.open();
            newWin.document.write('<html><head></head><style>table, td, th{border: 1px solid black;border-collapse: collapse;padding:5px;font-size:12px;} .noprint{display:none;} .alright{text-align: right;} .addrs{width: 30%;word-wrap: break-word;vertical-align: top;}</style><body onload="window.print()">' + divToPrint.innerHTML + '</body></html>');
            newWin.document.close();
            setTimeout(function() {
                newWin.close();
            }, 10);
        }

        function approveDebitnote(debid, srch_head, custs, sts) {
            var narr = '';
            if (custs == -1) narr = $("#narr2").val();
            else if (custs == 2) narr = $("#narr3").val();
            var ststxt = '';
            if (custs == -1 && narr == "") {
                $("#errormsg").html("! Narration 2 Required");
                $("#errordiv").show();
                $("#narr2").focus();
                return false;
            } else if (custs == 2 && narr == "") {
                $("#errormsg").html("! Narration 3 Required");
                $("#errordiv").show();
                $("#narr3").focus();
                return false;
            } else {
                $("#errormsg").html("");
                $("#errordiv").hide();
                if (sts == 2) ststxt = "Initially Approve";
                else if (sts == 1) ststxt = "Finally Approve";
                else if (sts == 3) ststxt = "Cancel";
                var isconfirm = confirm("Are you sure to " + ststxt + " the Debit Note ?");
                if (isconfirm == true) {
                    $.ajax({
                        url: "util2.php",
                        type: "POST",
                        data: {
                            action: "DbnApproval",
                            debid: debid,
                            srch_head: srch_head,
                            narr: narr,
                            custs: custs,
                            sts: sts
                        },
                        success: function(res) {
                            //$(".modal-body").html(res);
                            $('#myModal').modal('toggle');
                            location.reload();
                        }
                    });
                }
            }
        }
    </script>
<?php
} else if ($action == "DbnApproval") {
    $debid = $_REQUEST['debid'];
    $custs = $_REQUEST['custs'];
    $sts = $_REQUEST['sts'];
    $narr = $_REQUEST['narr'];

    include('../workflownotif.php');

    //============Approval=============
    $created_by = $db->shownamefromidAlt("created_by", "debit_notes", "id=$debid");
    $dbdate = $db->shownamefromidAlt("return_date", "debit_notes", "id=$debid");
    $dbyear = date("Y", strtotime($dbdate));
    if ($custs == 2 && $sts == 1) { //final approve

        $creditnocount = $db->shownamefromidAlt("COUNT(debit_note_no)", "debit_notes", "status=1 AND YEAR(return_date)=$dbyear");
        $nextcreditnocount = $creditnocount + 1;
        $dbntno = $updatepost['debit_note_no'] = "DBN" . date("y", strtotime($dbdate)) . sprintf('%06d', $nextcreditnocount);
        $updatepost['narr3'] = $narr;
        $updatepost['approved_by'] = $_SESSION['ERP_SESS_ID'];
        $updatepost['updated'] = date("Y-m-d H:i:s");

        //=========Work Flow Notification============
        $created_on = date('Y-m-d H:i:s');
        $page_url = "finance/debit_note_dtl.php?debid=$debid";
        $type_name = "Debit Note";
        $msg = $type_name . " $dbntno is Finally Approved.";
        $apprv_id = $created_by;
        saveNotice($con, $debid, $type_name, '', $page_url, '', $msg, $apprv_id, $empid, $created_on);
        //=========Work Flow Notification============

    } else if ($custs == 2 && $sts == 3) { //cancelled in final stage
        $updatepost['narr3'] = $narr;
        $updatepost['approved_by'] = $_SESSION['ERP_SESS_ID'];
        $updatepost['updated'] = date("Y-m-d H:i:s");

        //=========Work Flow Notification============
        $created_on = date('Y-m-d H:i:s');
        $page_url = "finance/debit_note_dtl.php?debid=$debid";
        $type_name = "Debit Note";
        $msg = $type_name . " is Cancelled.";
        $apprv_id = $created_by;
        saveNotice($con, $debid, $type_name, '', $page_url, '', $msg, $apprv_id, $empid, $created_on);
        //=========Work Flow Notification============
    } else if ($custs == -1 && $sts == 2) {
        $updatepost['narr2'] = $narr;
        $updatepost['ini_app_by'] = $_SESSION['ERP_SESS_ID'];
        $updatepost['ini_app_dt'] = date("Y-m-d H:i:s");
        //=========Work Flow Notification============
        $created_on = date('Y-m-d H:i:s');
        $page_url = "finance/debit_note_dtl.php?debid=$debid";
        $type_name = "Debit Note";
        $msg = $type_name . " is Pending for Final Approval";
        $apprv_id = "584"; //sisirkumar
        saveNotice($con, $debid, $type_name, '', $page_url, '', $msg, $apprv_id, $empid, $created_on);
        //=========Work Flow Notification============
    } else if ($custs == -1 && $sts == 3) {
        $updatepost['narr2'] = $narr;
        $updatepost['ini_app_by'] = $_SESSION['ERP_SESS_ID'];
        $updatepost['ini_app_dt'] = date("Y-m-d H:i:s");
        //=========Work Flow Notification============
        $created_on = date('Y-m-d H:i:s');
        $page_url = "finance/debit_note_dtl.php?debid=$debid";
        $type_name = "Debit Note";
        $msg = $type_name . " is Cancelled";
        $apprv_id = $created_by;
        saveNotice($con, $debid, $type_name, '', $page_url, '', $msg, $apprv_id, $empid, $created_on);
        //=========Work Flow Notification============
    }

    //$updatepost['narr2'] = $_REQUEST['narr2'];
    $updatepost['status'] = $sts; //Approved or cancelled 
    $updateqry = $db->updaterecord($updatepost, "debit_notes", "id=$debid");
    //============Approval=============
}

//======================================================================================
# Module Name: Finance Module
# Page Name: util2.php
# About Page: This page is used for Functionalities of Finance Reports.
# Creation By: Sandeep Kumar Jena
# Creation Date: 2021-12-17
# Modification By: Sreedhar Panigrahi
# Modification Date: 2024-05-01
# Linked Page(s): finreport.php, dbFunctions.php, etc
# Database Tables: fin_voucher, fin_voucher_details, etc
//======================================================================================

//=======functions for Vendor, transporter and employees financial report.
?>