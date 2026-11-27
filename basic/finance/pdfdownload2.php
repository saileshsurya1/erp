<?php
include_once('../mpdf/mpdf/vendor/autoload.php');

//require_once 'PHPMailer-master/class.phpmailer.php';
require_once('../auth.php');
require_once('../config.php');
include "dbFunctions.php";
$db = new Dbfunctions($con);
error_reporting(0);
//======================================================================================
# Module Name: Finance Module
# Page Name: pdfdownload2.php
# About Page: This page is used for PDF Download for Finance Reports.
# Creation By: Sandeep Kumar Jena
# Creation Date: 2021-12-17
# Modification By: Sandeep Kumar Jena
# Modification Date: 2022-01-18
# Linked Page(s): finreport.php, dbFunctions.php, etc
# Database Tables: fin_customers, credit_notes, crmwtp_dispatch_details, etc
//======================================================================================
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

$lnkwith = 'mstr_emp';
$Empsubtypes = $db->getSubtypeIds($lnkwith);
$array = explode(',', $Empsubtypes);
$array[] = 38;
$Empsubtypes2 = implode(',', $array);

if (isset($_POST['action']) && $_POST['action'] == "userledgstmt") {
    // print_r($_REQUEST);exit();
    $usrtype = $_REQUEST['us_type'];
    $orgns = $_REQUEST['organisation_id'];
    $from_date = $_REQUEST['frm_date'];
    $to_date = $_REQUEST['t_date'];
    $cust_id = $_REQUEST['c_id'];
    if ($usrtype == 1) {
        $user_type_name = "Supplier";
        $user_address = $db->shownamefromidAlt("supplier_address", "prj_supplier", "id=$cust_id");
        $en_ledgdtls = $db->getSupplierLedgerstatement($from_date, $to_date, $orgns, $cust_id);
    } else if ($usrtype == 2) {
        $user_type_name = "Vendor";
        $user_address = $db->shownamefromidAlt("vendor_address", "prj_vendor", "id=$cust_id");
        $en_ledgdtls = $db->getVendorLedgerstatement($from_date, $to_date, $orgns, $cust_id);
    } else if ($usrtype == 3) {
        $user_type_name = "Transporter";
        $user_address = $db->shownamefromidAlt("transport_address", "prj_transport", "id=$cust_id");
        $en_ledgdtls = $db->getTrnsprtrLedgerstatement($from_date, $to_date, $orgns, $cust_id);
    } else if ($usrtype == 4) {
        $user_type_name = "Employee";
        $user_address = $db->shownamefromidAlt("addr", "mstr_emp", "id=$cust_id");
        $en_ledgdtls = $db->getEmpLedgerstatement($from_date, $to_date, $orgns, $cust_id);
    } else if ($usrtype == 11) $user_type_name = "Customer";

    //==============use function=========
    //$en_ledgdtls=$db->getVendorLedgerstatement($from_date,$to_date,$orgns,$cust_id);
    $ledgdtls = json_decode($en_ledgdtls, true);
    $fromdate = $ledgdtls['fromdate'];
    $todate = $ledgdtls['todate'];
    $organisation = $ledgdtls['organisation'];
    $companynm = $ledgdtls['companynm'];
    $companynm = ucwords(strtolower($companynm));
    $ob = $ledgdtls['ob'];
    if (isset($ledgdtls['filter_ledg_array'])) {
        $filter_ledg_array = $ledgdtls['filter_ledg_array'];
    }
    //==============use function=========

    //$supplier_address=$db->shownamefromidAlt("vendor_address","prj_vendor","id=$cust_id");

    $sl = 0;
    $msgg = '';
    $msgg .= "
    <html>
        <head>
            <style type='text/css'>
                table, td, th{border: 0.1mm solid #c6bcbc;border-collapse: collapse;padding:5px;font-size:12px;}
                .alright{text-align: right;}
                .addrs{width: 110px;word-wrap: break-word;vertical-align: top;}
                .addrs0{width: 60px;word-wrap: break-word;vertical-align: top;}
                .addrs1{width: 80px;word-wrap: break-word;vertical-align: top;}
                .addrs2{width: 100px;word-wrap: break-word;vertical-align: top;}
                .addrs3{width: 350px;word-wrap: break-word;vertical-align: top;}
                .addrs4{width: 300px;word-wrap: break-word;vertical-align: top;}
                .rpimg{padding-top:2px;}
            </style>
        </head>
        <body style='font-family:Helvetica, Arial, sans-serif !important;'>";
    $msgg .= "
            <table align='center' style='background-color:#EFEFEF;width:650px;'>
                <thead>
                    <tr><td colspan='8' align='center'><strong>$user_type_name Ledger</strong></td></tr>
                    <tr>
                        <td colspan='4' class='addrs4'>
                            <strong>$user_type_name Details : </strong><br>$companynm<br>$user_address
                        </td>
                        <td colspan='4' class='addrs4'>
                            <strong>Organisation : </strong>$organisation<br>
                            <strong>Period : </strong>$fromdate to $todate<br>";
    if (isset($ob)) {
        $msgg .= "<strong>Opening Balance : </strong><img src='images/rupee.png' height='7' class='rpimg'>$ob";
    }
    $msgg .= "
                        </td>
                    </tr>
                    <tr class='success'>
                        <th align='center'>S/N</th>
                        <th align='center' class='addrs0'>Type</th>
                        <th align='center'>Date</th>
                        <th class='addrs1'>Reference</th>
                        <th class='addrs'>Particulars</th>
                        <th class='alright addrs1'>Dr.</th>
                        <th class='alright addrs1'>Cr.</th>
                        <th class='alright addrs1'>Balance</th>
                    </tr>
                </thead>
                <tbody>";
    $all_dr = 0;
    $all_cr = 0;
    $all_bal = 0;
    if (count($filter_ledg_array) > 0) {
        foreach ($filter_ledg_array as $key => $custrec) {
            $type = $custrec['type'];
            $id = $custrec['id'];
            $invoice_no = $custrec['invoice_no'];
            if ($type == 1) {
                $ttypename = "Bill";
                $particular_name = $invoice_no;
                $reference = '';
            } else if ($type == 2) {
                $reference = $custrec['particular_name'];
                $particular_name = $invoice_no;
                $dn_type = $custrec['invtype'];
                if ($dn_type == 1) $dbtpe = "Quantity Return";
                else if ($dn_type == 2) $dbtpe = "Rate difference";
                else if ($dn_type == 3) $dbtpe = "Cash Discount";
                $ttypename = "Debit Note (" . $dbtpe . ")";
            } else if ($type == 3) {
                $ttypename = "Expense";
                $particular_name = $custrec['particular_name'];
                $reference = $invoice_no;
            } else if ($type == 4) {
                $ttypename = "Bill Tds";
                $particular_name = $custrec['particulars'];
                $reference = $invoice_no;
            } else if ($type == 5) {
                $ttypename = "Adj. Entry";
                $particular_name = $custrec['particular_name'];
                $reference = $invoice_no;
            } else if ($type == 6) {
                $ttypename = "Payment";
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
            $bal = number_format((float)$bal, 2, '.', '');
            $createddate = $custrec['createddate'];
            $createddate = date("d-m-Y", strtotime($createddate));
            $dr = number_format((float)$dr, 2, '.', '');
            $cr = number_format((float)$cr, 2, '.', '');
            $bal = number_format((float)$bal, 2, '.', '');
            $sl++;
            $msgg .= "
                            <tr>
                                <td align='center'>$sl</td>
                                <td align='center' class='addrs0'>$ttypename</td>
                                <td align='center'>$createddate</td>
                                <td class='addrs1'>$reference</td>
                                <td class='addrs'>$particular_name</td>
                                <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$dr</td>
                                <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$cr</td>
                                <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$bal</td>
                            </tr>";
        }
        $all_dr = number_format((float)$all_dr, 2, '.', '');
        $all_cr = number_format((float)$all_cr, 2, '.', '');
        $all_bal = number_format((float)$all_bal, 2, '.', '');
        $msgg .= "
                            <tr>
                                <td class='alright' colspan='5'><strong>TOTAL</strong></td>
                                <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$all_dr</td>
                                <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$all_cr</td>
                                <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$bal</td>
                            </tr>";
    } else {
        $msgg .= "
                            <tr>
                                <td align='center' colspan='5'><strong style='color:red;'>! No Transactions</strong></td>
                                <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>0.00</td>
                                <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>0.00</td>
                                <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$ob</td>
                            </tr>";
    }
    $msgg .= "
                </tbody>
            </table>
        </body>
    </html>";
    //echo $msgg;exit();
    $pdfname = $user_type_name . "_ledger_" . time();
} else if (isset($_POST['action']) && $_POST['action'] == "tdslist4ledger") {
    $usrtype = $_REQUEST['us_type'];
    $orgns = $_REQUEST['organisation_id'];
    $fdts = $_REQUEST['frm_date'];
    $tdts = $_REQUEST['t_date'];
    $cust_id = $_REQUEST['c_id'];
    $fmdate = date("d-m-Y", strtotime($fdts));
    $todate = date("d-m-Y", strtotime($tdts));

    if ($orgns == 1000) {
        $orgstmt = "";
        $orgnname = "All";
    } else {
        $orgstmt = "AND org=$orgns";
        $orgnname = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$orgns");
    }

    //$orgnname=$db->shownamefromidAlt("organisation","prj_organisation","id=$orgns");
    if ($cust_id != "") $custstmt = "AND vendornm=$cust_id";
    else $custstmt = "";

    $custqry = $db->getRecordsfromDatabase("id,vendor_name,cstmrtype,tin_no,vendor_contact,vendor_pan", "prj_vendor", "id IN(SELECT vendornm FROM fin_voucher WHERE status=1 $orgstmt AND is_tds=1 $custstmt)", "vendor_name ASC", "");
    $credcnt = $custqry->num_rows;

    $sl = 0;
    $msgg = '';
    $msgg .= "
    <html>
        <head>
            <style type='text/css'>
                table, td, th{border: 0.1mm solid #c6bcbc;border-collapse: collapse;padding:5px;font-size:12px;}
                .alright{text-align: right;}
                .addrs{width: 250px;word-wrap: break-word;vertical-align: top;}
                .addrs1{width: 70px;word-wrap: break-word;vertical-align: top;}
                .addrs2{width: 100px;word-wrap: break-word;vertical-align: top;}
                .addrs3{width: 350px;word-wrap: break-word;vertical-align: top;}
                .addrs4{width: 300px;word-wrap: break-word;vertical-align: top;}
                .rpimg{padding-top:2px;}
            </style>
        </head>
        <body style='font-family:Helvetica, Arial, sans-serif !important;'>";
    $msgg .= "
            <table align='center' style='background-color:#EFEFEF;width:650px;'>
                <thead>
                    <tr><td colspan='5' align='center'><strong>TDS Payable Finance Report</strong></td></tr>
                    <tr>
                        <td colspan='3' class='addrs3'>
                            <strong>Period : </strong>" . $fmdate . " to " . $todate . "
                        </td>
                        <td colspan='2' class='addrs4'>
                            <strong>Organisation : </strong>" . $orgnname . "
                        </td>
                    </tr>
                    <tr class='success'>
                        <th align='center'>S/N</th>
                        <th align='center' class='addrs'>Vendor Name</th>
                        <th align='center' class='addrs1'>PAN No</th>
                        <th align='center' class='addrs'>Section</th>
                        <th class='alright addrs1'>Amount</th>
                    </tr>
                </thead>
                <tbody>";
    if ($credcnt > 0) {
        $sl = 0;
        $all_tot_tds_amount = 0;
        while ($custrec = $custqry->fetch_assoc()) {
            $id = $custrec['id'];
            $vendor_name = $custrec['vendor_name'];
            $vendor_name = ucwords(strtolower($vendor_name));
            $vendor_pan = $custrec['vendor_pan'];

            $en_ledgdtls = $db->getTDSVendLdgrStmt($fdts, $tdts, $orgns, $id);
            $ledgdtls = json_decode($en_ledgdtls, true);
            $filter_ledg_array = $ledgdtls['filter_ledg_array'][$id];
            $cntsec = count($filter_ledg_array);
            //echo'<pre>';print_r($filter_ledg_array);echo"</pre>";         
            $sl++;
            $ssl = 0;
            foreach ($filter_ledg_array as $tdshdid => $invcsed) {
                $sec_tds_amount = 0;
                $netsec_tds_amount = 0;
                foreach ($invcsed as $key => $invcs) {
                    $netsec_tds_amount += $sec_tds_amount = $invcs['tdsamnt'];
                    $all_tot_tds_amount += $sec_tds_amount;
                    $subtypenm = $invcs['subtypenm'];
                    $netsec_tds_amount = number_format((float)$netsec_tds_amount, 2, '.', '');
                }
                $msgg .= "
                                <tr>";
                if ($ssl == 0) {
                    $msgg .= "<td rowspan='" . $cntsec . "'>" . $sl . "</td>
                                        <td rowspan='" . $cntsec . "'>" . $vendor_name . "</td>
                                        <td rowspan='" . $cntsec . "'>" . $vendor_pan . "</td>";
                }

                $msgg .= "<td>" . $subtypenm . "</td>
                                    <td align='right'><img src='images/rupee.png' height='7' class='rpimg'>" . $netsec_tds_amount . "</td>
                                </tr>";
                $ssl++;
            }
        }
        $all_tot_tds_amount = number_format((float)$all_tot_tds_amount, 2, '.', '');

        if ($cntsec > 0) {
            $msgg .= "
                                <tr>
                                    <td class='alright' colspan='4'><strong>TOTAL</strong></td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'><strong>$all_tot_tds_amount</strong></td>
                                </tr>";
        } else {
            $msgg .= "
                                <tr>
                                    <td align='center' colspan='5'><strong style='color:red;'>! No Record Found</strong></td>
                                </tr>";
        }
    }
    $msgg .= "
                </tbody>
            </table>
        </body>
    </html>";
    //echo $msgg;exit();
    $pdfname = "tds_payable_fr_" . time();
} else if (isset($_POST['action']) && $_POST['action'] == "tdsreclist4ledger") {
    $usrtype = $_REQUEST['us_type'];
    $orgns = $_REQUEST['organisation_id'];
    $fdts = $_REQUEST['frm_date'];
    $tdts = $_REQUEST['t_date'];
    $cust_id = $_REQUEST['c_id'];
    $fmdate = date("d-m-Y", strtotime($fdts));
    $todate = date("d-m-Y", strtotime($tdts));

    if ($orgns == 1000) {
        $orgstmt = "";
        $orgnname = "All";
    } else {
        $orgstmt = "AND a.orgn=$orgns";
        $orgnname = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$orgns");
    }

    $companynm = $db->shownamefromidAlt("companynm", "fin_customers", "id=$custid");
    //$orgnname=$db->shownamefromidAlt("organisation","prj_organisation","id=$orgns");

    if ($custid != "") $custstmt = "AND companynm='$companynm'";
    else $custstmt = "";

    $custqry = $db->getRecordsfromDatabase("id,companynm,cstmrtype,gstin,pan", "fin_customers", "companynm IN(SELECT a.client_name FROM prj_billprint a
    LEFT JOIN coll_collection b ON a.id=b.bill_id
    LEFT JOIN coll_cllt_deduction c ON c.unique_id=b.unique_id
    WHERE c.collt_deduction=59 AND a.first_approve_status='1' AND a.second_approve_status='1' AND a.orgn=$orgns) $custstmt", "companynm ASC", "");

    //$custqry=$db->getRecordsfromDatabase("id,vendor_name,cstmrtype,tin_no,vendor_contact,vendor_pan","prj_vendor","id IN(SELECT vendornm FROM fin_voucher WHERE status=3 AND org=$orgns AND is_tds=1 $custstmt)","vendor_name ASC","");
    $credcnt = $custqry->num_rows;

    $sl = 0;
    $msgg = '';
    $msgg .= "
    <html>
        <head>
            <style type='text/css'>
                table, td, th{border: 0.1mm solid #c6bcbc;border-collapse: collapse;padding:5px;font-size:12px;}
                .alright{text-align: right;}
                .addrs{width: 250px;word-wrap: break-word;vertical-align: top;}
                .addrs1{width: 70px;word-wrap: break-word;vertical-align: top;}
                .addrs2{width: 100px;word-wrap: break-word;vertical-align: top;}
                .addrs3{width: 350px;word-wrap: break-word;vertical-align: top;}
                .addrs4{width: 300px;word-wrap: break-word;vertical-align: top;}
                .rpimg{padding-top:2px;}
            </style>
        </head>
        <body style='font-family:Helvetica, Arial, sans-serif !important;'>";
    $msgg .= "
            <table align='center' style='background-color:#EFEFEF;width:650px;'>
                <thead>
                    <tr><td colspan='5' align='center'><strong>TDS Receivable Finance Report</strong></td></tr>
                    <tr>
                        <td colspan='3' class='addrs3'>
                            <strong>Period : </strong>" . $fmdate . " to " . $todate . "
                        </td>
                        <td colspan='2' class='addrs4'>
                            <strong>Organisation : </strong>" . $orgnname . "
                        </td>
                    </tr>
                    <tr class='success'>
                        <th align='center'>S/N</th>
                        <th class='addrs'>Customer Name</th>
                        <th class='addrs1'>PAN No</th>
                        <th class='addrs'>Section</th>
                        <th class='alright addrs1'>Amount</th>
                    </tr>
                </thead>
                <tbody>";
    if ($credcnt > 0) {
        $sl = 0;
        $all_tot_tds_amount = 0;
        while ($custrec = $custqry->fetch_assoc()) {
            $id = $custrec['id'];
            $gstin = $custrec['gstin'];
            $companynm = $custrec['companynm'];
            $companynm = ucwords(strtolower($companynm));
            $pan = $custrec['pan'];

            $en_ledgdtls = $db->getTDSColLdgrStmt($fdts, $tdts, $orgns, $id);
            $ledgdtls = json_decode($en_ledgdtls, true);
            $filter_ledg_array = $ledgdtls['filter_ledg_array'][$id];
            $cntsec = count($filter_ledg_array);
            $sl++;
            $ssl = 0;
            foreach ($filter_ledg_array as $tdshdid => $invcsed) {
                $sec_tds_amount = 0;
                $netsec_tds_amount = 0;
                foreach ($invcsed as $key => $invcs) {
                    $netsec_tds_amount += $sec_tds_amount = $invcs['tdsamnt'];
                    $all_tot_tds_amount += $sec_tds_amount;
                    $subtypenm = $invcs['subtypenm'];
                    $netsec_tds_amount = number_format((float)$netsec_tds_amount, 2, '.', '');
                }
                $msgg .= "
                                <tr>";
                if ($ssl == 0) {
                    $msgg .= "<td rowspan='" . $cntsec . "'>" . $sl . "</td>
                                        <td rowspan='" . $cntsec . "'>" . $companynm . "</td>
                                        <td rowspan='" . $cntsec . "'>" . $pan . "</td>";
                }

                $msgg .= "<td>" . $subtypenm . "</td>
                                    <td align='right'><img src='images/rupee.png' height='7' class='rpimg'>" . $netsec_tds_amount . "</td>
                                </tr>";
                $ssl++;
            }
        }
        $all_tot_tds_amount = number_format((float)$all_tot_tds_amount, 2, '.', '');

        if ($cntsec > 0) {
            $msgg .= "
                                <tr>
                                    <td class='alright' colspan='4'><strong>TOTAL</strong></td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'><strong>$all_tot_tds_amount</strong></td>
                                </tr>";
        } else {
            $msgg .= "
                                <tr>
                                    <td align='center' colspan='5'><strong style='color:red;'>! No Record Found</strong></td>
                                </tr>";
        }
    }
    $msgg .= "
                </tbody>
            </table>
        </body>
    </html>";
    //echo $msgg;exit();
    $pdfname = "tds_receivable_fr_" . time();
} else if (isset($_POST['action']) && $_POST['action'] == "tdssallist4ledger") {
    $usrtype = $_REQUEST['us_type'];
    $orgns = $_REQUEST['organisation_id'];
    $fdts = $_REQUEST['frm_date'];
    $tdts = $_REQUEST['t_date'];
    $cust_id = $_REQUEST['c_id'];
    $fmdate = date("d-m-Y", strtotime($fdts));
    $todate = date("d-m-Y", strtotime($tdts));

    if ($orgns == 1000) {
        $orgstmt = "";
        $orgnname = "All";
    } else {
        $orgstmt = "AND org_id=$orgns";
        $orgnname = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$orgns");
    }
    //$orgnname=$db->shownamefromidAlt("organisation","prj_organisation","id=$orgns");

    if ($custid != "") $custstmt = "AND a.id='$custid'";
    else $custstmt = "";

    $custqry = $db->getRecordsfromDatabase("a.id,a.fullname AS companynm,b.statutory_pan_no AS pan", "mstr_emp a LEFT JOIN hr_employee_service_register b ON a.id=b.emp_name", "a.id IN(SELECT emp_name FROM hr_employee_service_register WHERE id IN(SELECT emp_srvc_reg_id FROM hr_monthly_deduction WHERE appr_status='3' AND status='1' AND org_id=$orgns)) $custstmt", "a.fullname ASC", "");

    //$custqry=$db->getRecordsfromDatabase("id,vendor_name,cstmrtype,tin_no,vendor_contact,vendor_pan","prj_vendor","id IN(SELECT vendornm FROM fin_voucher WHERE status=3 AND org=$orgns AND is_tds=1 $custstmt)","vendor_name ASC","");
    $credcnt = $custqry->num_rows;

    $sl = 0;
    $msgg = '';
    $msgg .= "
    <html>
        <head>
            <style type='text/css'>
                table, td, th{border: 0.1mm solid #c6bcbc;border-collapse: collapse;padding:5px;font-size:12px;}
                .alright{text-align: right;}
                .addrs{width: 250px;word-wrap: break-word;vertical-align: top;}
                .addrs1{width: 70px;word-wrap: break-word;vertical-align: top;}
                .addrs2{width: 100px;word-wrap: break-word;vertical-align: top;}
                .addrs3{width: 350px;word-wrap: break-word;vertical-align: top;}
                .addrs4{width: 300px;word-wrap: break-word;vertical-align: top;}
                .rpimg{padding-top:2px;}
            </style>
        </head>
        <body style='font-family:Helvetica, Arial, sans-serif !important;'>";
    $msgg .= "
            <table align='center' style='background-color:#EFEFEF;width:650px;'>
                <thead>
                    <tr><td colspan='5' align='center'><strong>TDS on Salary Report</strong></td></tr>
                    <tr>
                        <td colspan='3' class='addrs3'>
                            <strong>Period : </strong>" . $fmdate . " to " . $todate . "
                        </td>
                        <td colspan='2' class='addrs4'>
                            <strong>Organisation : </strong>" . $orgnname . "
                        </td>
                    </tr>
                    <tr class='success'>
                        <th align='center'>S/N</th>
                        <th class='addrs'>Employee Name</th>
                        <th class='addrs1'>PAN No</th>
                        <th class='addrs'>Section</th>
                        <th class='alright addrs1'>Amount</th>
                    </tr>
                </thead>
                <tbody>";
    if ($credcnt > 0) {
        $sl = 0;
        $all_tot_tds_amount = 0;
        while ($custrec = $custqry->fetch_assoc()) {
            $id = $custrec['id'];
            $gstin = $custrec['gstin'];
            $companynm = $custrec['companynm'];
            $companynm = ucwords(strtolower($companynm));
            $pan = $custrec['pan'];

            $en_ledgdtls = $db->getTDSSalLdgrStmt($fdts, $tdts, $orgns, $id);
            $ledgdtls = json_decode($en_ledgdtls, true);
            $filter_ledg_array = $ledgdtls['filter_ledg_array'][$id];
            $cntsec = count($filter_ledg_array);
            $sl++;
            $ssl = 0;
            foreach ($filter_ledg_array as $tdshdid => $invcsed) {
                $sec_tds_amount = 0;
                $netsec_tds_amount = 0;
                foreach ($invcsed as $key => $invcs) {
                    $netsec_tds_amount += $sec_tds_amount = $invcs['tdsamnt'];
                    $all_tot_tds_amount += $sec_tds_amount;
                    $subtypenm = $invcs['subtypenm'];
                    $netsec_tds_amount = number_format((float)$netsec_tds_amount, 2, '.', '');
                }
                $msgg .= "
                                <tr>";
                if ($ssl == 0) {
                    $msgg .= "<td rowspan='" . $cntsec . "'>" . $sl . "</td>
                                        <td rowspan='" . $cntsec . "'>" . $companynm . "</td>
                                        <td rowspan='" . $cntsec . "'>" . $pan . "</td>";
                }

                $msgg .= "<td>" . $subtypenm . "</td>
                                    <td align='right'><img src='images/rupee.png' height='7' class='rpimg'>" . $netsec_tds_amount . "</td>
                                </tr>";
                $ssl++;
            }
        }
        $all_tot_tds_amount = number_format((float)$all_tot_tds_amount, 2, '.', '');

        if ($cntsec > 0) {
            $msgg .= "
                                <tr>
                                    <td class='alright' colspan='4'><strong>TOTAL</strong></td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'><strong>$all_tot_tds_amount</strong></td>
                                </tr>";
        } else {
            $msgg .= "
                                <tr>
                                    <td align='center' colspan='5'><strong style='color:red;'>! No Record Found</strong></td>
                                </tr>";
        }
    }
    $msgg .= "
                </tbody>
            </table>
        </body>
    </html>";
    //echo $msgg;exit();
    $pdfname = "tds_salary_fr_" . time();
} else if (isset($_POST['action']) && $_POST['action'] == "tdsinvlist") {
    $usrtype = $_REQUEST['us_type'];
    $orgns = $_REQUEST['organisation_id'];
    $vendid = $_REQUEST['vendid'];
    $from_date = $_REQUEST['frm_date'];
    $to_date = $_REQUEST['t_date'];
    $cust_id = $_REQUEST['c_id'];
    $secid = $_REQUEST['section_id'];
    if ($orgns == 1000) {
        //$orgstmt="";
        $organisation = "All";
    } else {
        //$orgstmt="AND org_id=$orgns";
        $organisation = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$orgns");
    }
    //$organisation=$db->shownamefromidAlt("organisation","prj_organisation","id=$orgns");
    $fromdate = date("d-m-Y", strtotime($from_date));
    $todate = date("d-m-Y", strtotime($to_date));

    //==============use function=========
    $en_ledgdtls = $db->getTDSVendLdgrStmt($from_date, $to_date, $orgns, $cust_id, $secid);
    $ledgdtls = json_decode($en_ledgdtls, true);
    $filter_ledg_array = $ledgdtls['filter_ledg_array'][$cust_id];
    $vendor_name = $filter_ledg_array[$secid][0]['vendor_name'];
    $subtypenm = $filter_ledg_array[$secid][0]['subtypenm'];
    //echo"secid=".$secid;
    //echo'<pre>erere=';print_r($filter_ledg_array);echo"</pre>";exit();
    //==============use function=========
    $sl = 0;
    $msgg = '';
    $msgg .= "
    <html>
        <head>
            <style type='text/css'>
                table, td, th{border: 0.1mm solid #c6bcbc;border-collapse: collapse;padding:5px;font-size:12px;}
                .alright{text-align: right;}
                .addrs{width: 150px;word-wrap: break-word;vertical-align: top;}
                .addrs1{width: 50px;word-wrap: break-word;vertical-align: top;}
                .addrs2{width: 100px;word-wrap: break-word;vertical-align: top;}
                .addrs3{width: 350px;word-wrap: break-word;vertical-align: top;}
                .addrs4{width: 300px;word-wrap: break-word;vertical-align: top;}
                .rpimg{padding-top:2px;}
            </style>
        </head>
        <body style='font-family:Helvetica, Arial, sans-serif !important;'>";
    $msgg .= "
            <table align='center' style='background-color:#EFEFEF;width:650px;'>
                <thead>
                    <tr><td colspan='5' align='center'><strong>TDS Invoice List</strong></td></tr>
                    <tr>
                        <td colspan='3'>
                            <strong>Organisation : </strong>$organisation<br>
                            <strong>Period : </strong>$fromdate to $todate
                        </td>
                        <td colspan='2'>
                            <strong>Vendor : </strong>$vendor_name<br>
                            <strong>Section : </strong>$subtypenm
                        </td>
                    </tr>
                    <tr class='success'>
                        <th align='center' class='addrs1'>S/N</th>
                        <th align='center' class='addrs'>Date</th>
                        <th align='center' class='addrs'>Invoice No.</th>
                        <th class='alright addrs'>Invoice Amount</th>
                        <th class='alright addrs'>TDS Amount</th>
                    </tr>
                </thead>
                <tbody>";
    if (count($filter_ledg_array[$secid]) > 0) {
        $sl = 0;
        $tot_tds_amount = 0;
        $tot_inv_amount = 0;
        foreach ($filter_ledg_array[$secid] as $keyy => $invcs) {
            $invid = $invcs['id'];
            $crtdt = $invcs['crtdt'];
            $createddate = date("d-m-Y", strtotime($crtdt));
            $invoice_no = $invcs['invoice_no'];
            $tot_inv_amount += $invamnt = $invcs['invamnt'];
            $tot_tds_amount += $sec_tds_amount = $invcs['tdsamnt'];
            //$subtypenm=$invcs['subtypenm'];
            $invamnt = number_format((float)$invamnt, 2, '.', '');
            $sec_tds_amount = number_format((float)$sec_tds_amount, 2, '.', '');
            $sl++;
            $msgg .= "
                            <tr>
                                <td align='center'>$sl</td>
                                <td align='center'>$createddate</td>
                                <td align='center'>$invoice_no</td>
                                <td align='right'><img src='images/rupee.png' height='7' class='rpimg'>$invamnt</td>
                                <td align='right'><img src='images/rupee.png' height='7' class='rpimg'>$sec_tds_amount</td>
                            </tr>";
        }
        $tot_tds_amount = number_format((float)$tot_tds_amount, 2, '.', '');
        $tot_inv_amount = number_format((float)$tot_inv_amount, 2, '.', '');
        $msgg .= "<tr>
                                    <td class='alright' colspan='3'><strong>TOTAL</strong></td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'><strong>$tot_inv_amount</strong></td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'><strong>$tot_tds_amount</strong></td>
                                </tr>";
    } else {
        $msgg .= "<tr>
                                    <td align='center' colspan='5'><strong style='color:red;'>! No Record Found</strong></td>
                                </tr>";
    }
    $msgg .= "
                </tbody>
            </table>
        </body>
    </html>";
    //echo $msgg;exit();
    $pdfname = "tdsinvlist_" . time();
} else if (isset($_POST['action']) && $_POST['action'] == "tdsinvlist2") {
    $usrtype = $_REQUEST['us_type'];
    $orgns = $_REQUEST['organisation_id'];
    $vendid = $_REQUEST['vendid'];
    $from_date = $_REQUEST['frm_date'];
    $to_date = $_REQUEST['t_date'];
    $cust_id = $_REQUEST['c_id'];
    $secid = $_REQUEST['section_id'];
    if ($orgns == 1000) {
        $organisation = "All";
    } else {
        $organisation = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$orgns");
    }
    //$organisation=$db->shownamefromidAlt("organisation","prj_organisation","id=$orgns");
    $fromdate = date("d-m-Y", strtotime($from_date));
    $todate = date("d-m-Y", strtotime($to_date));

    //==============use function=========
    $en_ledgdtls = $db->getTDSColLdgrStmt($from_date, $to_date, $orgns, $cust_id, $secid);
    $ledgdtls = json_decode($en_ledgdtls, true);
    $filter_ledg_array = $ledgdtls['filter_ledg_array'][$cust_id];
    $client_name = $filter_ledg_array[$secid][0]['client_name'];
    $subtypenm = $filter_ledg_array[$secid][0]['subtypenm'];
    //echo"secid=".$secid;
    //echo'<pre>erere=';print_r($filter_ledg_array);echo"</pre>";exit();
    //==============use function=========
    $sl = 0;
    $msgg = '';
    $msgg .= "
    <html>
        <head>
            <style type='text/css'>
                table, td, th{border: 0.1mm solid #c6bcbc;border-collapse: collapse;padding:5px;font-size:12px;}
                .alright{text-align: right;}
                .addrs{width: 150px;word-wrap: break-word;vertical-align: top;}
                .addrs1{width: 50px;word-wrap: break-word;vertical-align: top;}
                .addrs2{width: 100px;word-wrap: break-word;vertical-align: top;}
                .addrs3{width: 350px;word-wrap: break-word;vertical-align: top;}
                .addrs4{width: 300px;word-wrap: break-word;vertical-align: top;}
                .rpimg{padding-top:2px;}
            </style>
        </head>
        <body style='font-family:Helvetica, Arial, sans-serif !important;'>";
    $msgg .= "
            <table align='center' style='background-color:#EFEFEF;width:650px;'>
                <thead>
                    <tr><td colspan='5' align='center'><strong>TDS Receivable Invoice List</strong></td></tr>
                    <tr>
                        <td colspan='3'>
                            <strong>Organisation : </strong>$organisation<br>
                            <strong>Period : </strong>$fromdate to $todate
                        </td>
                        <td colspan='2'>
                            <strong>Customer : </strong>$client_name<br>
                            <strong>Section : </strong>$subtypenm
                        </td>
                    </tr>
                    <tr class='success'>
                        <th align='center' class='addrs1'>S/N</th>
                        <th align='center' class='addrs'>Date</th>
                        <th align='center' class='addrs'>Invoice No.</th>
                        <th class='alright addrs'>Invoice Amount</th>
                        <th class='alright addrs'>TDS Amount</th>
                    </tr>
                </thead>
                <tbody>";
    if (count($filter_ledg_array[$secid]) > 0) {
        $sl = 0;
        $tot_tds_amount = 0;
        $tot_inv_amount = 0;
        foreach ($filter_ledg_array[$secid] as $keyy => $invcs) {
            $invid = $invcs['id'];
            $crtdt = $invcs['crtdt'];
            $createddate = date("d-m-Y", strtotime($crtdt));
            $invoice_no = $invcs['invoice_no'];
            $tot_inv_amount += $invamnt = $invcs['invamnt'];
            $tot_tds_amount += $sec_tds_amount = $invcs['tdsamnt'];
            //$subtypenm=$invcs['subtypenm'];
            $invamnt = number_format((float)$invamnt, 2, '.', '');
            $sec_tds_amount = number_format((float)$sec_tds_amount, 2, '.', '');
            $sl++;
            $msgg .= "
                            <tr>
                                <td align='center'>$sl</td>
                                <td align='center'>$createddate</td>
                                <td align='center'>$invoice_no</td>
                                <td align='right'><img src='images/rupee.png' height='7' class='rpimg'>$invamnt</td>
                                <td align='right'><img src='images/rupee.png' height='7' class='rpimg'>$sec_tds_amount</td>
                            </tr>";
        }
        $tot_tds_amount = number_format((float)$tot_tds_amount, 2, '.', '');
        $tot_inv_amount = number_format((float)$tot_inv_amount, 2, '.', '');
        $msgg .= "<tr>
                                    <td class='alright' colspan='3'><strong>TOTAL</strong></td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'><strong>$tot_inv_amount</strong></td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'><strong>$tot_tds_amount</strong></td>
                                </tr>";
    } else {
        $msgg .= "<tr>
                                    <td align='center' colspan='5'><strong style='color:red;'>! No Record Found</strong></td>
                                </tr>";
    }
    $msgg .= "
                </tbody>
            </table>
        </body>
    </html>";
    //echo $msgg;exit();
    $pdfname = "tds_rcvinvlist_" . time();
} else if (isset($_POST['action']) && $_POST['action'] == "tdssallist") {
    $usrtype = $_REQUEST['us_type'];
    $orgns = $_REQUEST['organisation_id'];
    //$vendid = $_REQUEST['vendid'];
    $from_date = $_REQUEST['frm_date'];
    $to_date = $_REQUEST['t_date'];
    $cust_id = $_REQUEST['c_id'];
    $secid = $_REQUEST['section_id'];
    if ($orgns == 1000) {
        $organisation = "All";
    } else {
        $organisation = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$orgns");
    }
    //$organisation=$db->shownamefromidAlt("organisation","prj_organisation","id=$orgns");
    $fromdate = date("d-m-Y", strtotime($from_date));
    $todate = date("d-m-Y", strtotime($to_date));

    //==============use function=========
    $en_ledgdtls = $db->getTDSSalLdgrStmt($from_date, $to_date, $orgns, $cust_id, $secid);
    $ledgdtls = json_decode($en_ledgdtls, true);
    $filter_ledg_array = $ledgdtls['filter_ledg_array'][$cust_id];
    $client_name = $filter_ledg_array[$secid][0]['client_name'];
    $subtypenm = $filter_ledg_array[$secid][0]['subtypenm'];
    //echo"secid=".$secid;
    //echo'<pre>erere=';print_r($filter_ledg_array);echo"</pre>";exit();
    //==============use function=========
    $sl = 0;
    $msgg = '';
    $msgg .= "
    <html>
        <head>
            <style type='text/css'>
                table, td, th{border: 0.1mm solid #c6bcbc;border-collapse: collapse;padding:5px;font-size:12px;}
                .alright{text-align: right;}
                .addrs{width: 150px;word-wrap: break-word;vertical-align: top;}
                .addrs1{width: 50px;word-wrap: break-word;vertical-align: top;}
                .addrs2{width: 100px;word-wrap: break-word;vertical-align: top;}
                .addrs3{width: 350px;word-wrap: break-word;vertical-align: top;}
                .addrs4{width: 300px;word-wrap: break-word;vertical-align: top;}
                .rpimg{padding-top:2px;}
            </style>
        </head>
        <body style='font-family:Helvetica, Arial, sans-serif !important;'>";
    $msgg .= "
            <table align='center' style='background-color:#EFEFEF;width:650px;'>
                <thead>
                    <tr><td colspan='5' align='center'><strong>TDS on Salary Details</strong></td></tr>
                    <tr>
                        <td colspan='3'>
                            <strong>Organisation : </strong>$organisation<br>
                            <strong>Period : </strong>$fromdate to $todate
                        </td>
                        <td colspan='2'>
                            <strong>Customer : </strong>$client_name<br>
                            <strong>Section : </strong>$subtypenm
                        </td>
                    </tr>
                    <tr class='success'>
                        <th align='center' class='addrs1'>S/N</th>
                        <th align='center' class='addrs'>Date</th>
                        <th align='center' class='addrs'>Month/Year</th>
                        <th class='alright addrs'>Salary</th>
                        <th class='alright addrs'>TDS Amount</th>
                    </tr>
                </thead>
                <tbody>";
    if (count($filter_ledg_array[$secid]) > 0) {
        $sl = 0;
        $tot_tds_amount = 0;
        $totctc_amount = 0;
        foreach ($filter_ledg_array[$secid] as $keyy => $invcs) {
            $invid = $invcs['id'];
            $crtdt = $invcs['crtdt'];
            $createddate = date("d-m-Y", strtotime($crtdt));
            $month = $invcs['month'];
            $monthyear = date("M/Y", strtotime($month . '-01'));
            $totctc_amount += $ctcamnt = $invcs['ctcamnt'];
            $tot_tds_amount += $sec_tds_amount = $invcs['tdsamnt'];
            //$subtypenm=$invcs['subtypenm'];
            $ctcamnt = number_format((float)$ctcamnt, 2, '.', '');
            $sec_tds_amount = number_format((float)$sec_tds_amount, 2, '.', '');
            $sl++;
            $msgg .= "
                            <tr>
                                <td align='center'>$sl</td>
                                <td align='center'>$createddate</td>
                                <td align='center'>$monthyear</td>
                                <td align='right'><img src='images/rupee.png' height='7' class='rpimg'>$ctcamnt</td>
                                <td align='right'><img src='images/rupee.png' height='7' class='rpimg'>$sec_tds_amount</td>
                            </tr>";
        }
        $tot_tds_amount = number_format((float)$tot_tds_amount, 2, '.', '');
        $totctc_amount = number_format((float)$totctc_amount, 2, '.', '');
        $msgg .= "<tr>
                                    <td class='alright' colspan='3'><strong>TOTAL</strong></td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'><strong>$totctc_amount</strong></td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'><strong>$tot_tds_amount</strong></td>
                                </tr>";
    } else {
        $msgg .= "<tr>
                                    <td align='center' colspan='5'><strong style='color:red;'>! No Record Found</strong></td>
                                </tr>";
    }
    $msgg .= "
                </tbody>
            </table>
        </body>
    </html>";
    //echo $msgg;exit();
    $pdfname = "tds_sallist_" . time();
} else if (isset($_POST['action']) && $_POST['action'] == "genledgstmt") {
    //$usrtype = $_REQUEST['us_type'];  
    $orgns = $_REQUEST['organisation_id'];
    $from_date = $_REQUEST['frm_date'];
    $to_date = $_REQUEST['t_date'];
    $cust_id = $_REQUEST['c_id'];

    $user_type_name = "General Ledger";
    //$user_address=$db->shownamefromidAlt("vendor_address","prj_vendor","id=$cust_id");
    $en_ledgdtls = $db->getGeneralLedgerstatement($from_date, $to_date, $orgns, $cust_id);

    //==============use function=========
    //$en_ledgdtls=$db->getVendorLedgerstatement($from_date,$to_date,$orgns,$cust_id);
    $ledgdtls = json_decode($en_ledgdtls, true);
    $fromdate = $ledgdtls['fromdate'];
    $todate = $ledgdtls['todate'];
    $organisation = $ledgdtls['organisation'];
    $companynm = $ledgdtls['companynm'];
    $companynm = ucwords(strtolower($companynm));
    $ob = $ledgdtls['ob'];
    if (isset($ledgdtls['filter_ledg_array'])) {
        $filter_ledg_array = $ledgdtls['filter_ledg_array'];
    }
    //==============use function=========

    //$supplier_address=$db->shownamefromidAlt("vendor_address","prj_vendor","id=$cust_id");

    $sl = 0;
    $msgg = '';
    $msgg .= "
    <html>
        <head>
            <style type='text/css'>
                table, td, th{border: 0.1mm solid #c6bcbc;border-collapse: collapse;padding:5px;font-size:12px;}
                .alright{text-align: right;}
                .addrs{width: 140px;word-wrap: break-word;vertical-align: top;}
                .addrs1{width: 100px;word-wrap: break-word;vertical-align: top;}
                .addrs2{width: 100px;word-wrap: break-word;vertical-align: top;}
                .addrs3{width: 350px;word-wrap: break-word;vertical-align: top;}
                .addrs4{width: 300px;word-wrap: break-word;vertical-align: top;}
                .rpimg{padding-top:2px;}
            </style>
        </head>
        <body style='font-family:Helvetica, Arial, sans-serif !important;'>";
    $msgg .= "
            <table align='center' style='background-color:#EFEFEF;width:650px;'>
                <thead>
                    <tr><td colspan='7' align='center'><strong>$user_type_name Ledger</strong></td></tr>
                    <tr>
                        <td colspan='4' class='addrs3'>
                            <strong>$user_type_name Details : </strong><br>$companynm
                        </td>
                        <td colspan='3' class='addrs4'>
                            <strong>Organisation : </strong>$organisation<br>
                            <strong>Period : </strong>$fromdate to $todate<br>";
    if (isset($ob)) {
        $msgg .= "<strong>Opening Balance : </strong><img src='images/rupee.png' height='7' class='rpimg'>$ob";
    }
    $msgg .= "
                        </td>
                    </tr>
                    <tr class='success'>
                        <th align='center'>S/N</th>
                        <th align='center'>Date</th>
                        <th class='addrs1'>Reference</th>
                        <th class='addrs'>Particulars</th>
                        <th class='alright addrs2'>Dr.</th>
                        <th class='alright addrs2'>Cr.</th>
                        <th class='alright addrs2'>Balance</th>
                    </tr>
                </thead>
                <tbody>";
    $all_dr = 0;
    $all_cr = 0;
    $all_bal = 0;
    if (count($filter_ledg_array) > 0) {
        foreach ($filter_ledg_array as $key => $custrec) {
            $type = $custrec['type'];
            $id = $custrec['id'];
            $invoice_no = $custrec['invoice_no'];

            $particular_name = $invoice_no;
            $reference = $invoice_no;
            /*if($type==2){
                                $reference=$custrec['particular_name'];
                                $particular_name=$invoice_no;
                            }
                            else if($type==6 || $type==5 || $type==3){
                                $particular_name=$custrec['particular_name'];
                                $reference=$invoice_no;
                            }
                            else if($usrtype==4 && $type==2){
                                $particular_name=$custrec['particular_name'];
                                $reference=$invoice_no;
                            }else{
                                $particular_name=$invoice_no;
                                $reference=$invoice_no;
                            }*/

            if ($type == 6 || $type == 5 || $type == 3 || $type == 10 || $type == 11 || $type == 12) {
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
            $bal = number_format((float)$bal, 2, '.', '');
            $createddate = $custrec['createddate'];
            $createddate = date("d-m-Y", strtotime($createddate));
            $dr = number_format((float)$dr, 2, '.', '');
            $cr = number_format((float)$cr, 2, '.', '');
            $bal = number_format((float)$bal, 2, '.', '');
            $sl++;
            $msgg .= "
                            <tr>
                                <td align='center'>$sl</td>
                                <td align='center'>$createddate</td>
                                <td class='addrs1'>$reference</td>
                                <td class='addrs'>$particular_name</td>
                                <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$dr</td>
                                <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$cr</td>
                                <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$bal</td>
                            </tr>";
        }
        $all_dr = number_format((float)$all_dr, 2, '.', '');
        $all_cr = number_format((float)$all_cr, 2, '.', '');
        $all_bal = number_format((float)$all_bal, 2, '.', '');
        $msgg .= "
                            <tr>
                                <td class='alright' colspan='4'><strong>TOTAL</strong></td>
                                <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$all_dr</td>
                                <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$all_cr</td>
                                <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$bal</td>
                            </tr>";
    } else {
        $msgg .= "
                            <tr>
                                <td align='center' colspan='4'><strong style='color:red;'>! No Transactions</strong></td>
                                <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>0.00</td>
                                <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>0.00</td>
                                <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$ob</td>
                            </tr>";
    }
    $msgg .= "
                </tbody>
            </table>
        </body>
    </html>";
    //echo $msgg;exit();
    $pdfname = $user_type_name . "_ledger_" . time();
} else if (isset($_POST['action']) && $_POST['action'] == "genlist4ledgr") {
    include_once("../mpdf/mpdf/mpdf.php");
    $mpdf = $mpdf = new mPDF('c', '', 0, 'Arial', 5, 5, 8, 8, 5, 5, 'P');
    $mpdf->setFooter('{PAGENO}');
    ob_start();

    $orgns = $_REQUEST['organisation_id'];
    $fmdate = $_REQUEST['frm_date'];
    $fdts = date("Y-m-d", strtotime($fmdate));
    $todate = $_REQUEST['t_date'];
    $tdts = date("Y-m-d", strtotime($todate));
    $custid = $_REQUEST['c_id'];

    if (isset($custid) && $custid != "") {
        $idstmt = "AND a.expense_reasons=$custid";
        $idstmt2 = "AND inv_typ=$custid"; //2
        $idstmt3 = "AND b.othrhd=$custid"; //2
        $idstmt4 = "AND a.opnbalfor=$custid";
        $idstmt5 = "AND a.epf_employee=$custid";
        $idstmt6 = "AND a.esi_employee=$custid";
        $idstmt7 = "AND a.esi_employer=$custid";
        $idstmt66 = "AND b.payment_creditor=$custid";
    } else {
        $idstmt = "";
        $idstmt2 = "";
        $idstmt3 = "";
        $idstmt4 = "";
        $idstmt5 = "";
        $idstmt6 = "";
        $idstmt7 = "";
        $idstmt66 = "";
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
        $orgstmt10 = "";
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
        $orgstmt10 = "AND b.org_nm=$orgns";
        $orgnname = shownamefromidAlt($con, "organisation", "prj_organisation", "id=$orgns");
    }

    //==========details===============
    $ledgrres = mysqli_query($con, "SELECT * FROM (
			(SELECT 15 AS usertype, 3 AS type, b.id, a.expense_reasons AS userid, d.subtypenm AS username, NULL AS gstin, b.ref_no AS invoice_no, NULL AS cr, a.amount AS dr, a.exp_dt AS createddate FROM exp_journal_expenditure a LEFT JOIN exp_journal_entry b ON a.journal_id=b.id LEFT JOIN fin_grouping_subtype d ON d.id=a.expense_reasons WHERE b.finl_aprvl='1' AND d.status='1' AND (d.lnkwith='Indivisual' OR d.lnkwith='') $orgstmt2 $idstmt)									    	
	    	
            UNION ALL
	    	(SELECT 15 AS usertype, 5 AS type, a.id, b.inv_typ AS userid, d.subtypenm AS username, NULL AS gstin, a.adj_no AS invoice_no, NULL AS cr, b.crdt AS dr, a.entry_date AS createddate FROM adjustment_entry a RIGHT JOIN adjustment_entry_details b ON a.id=b.adj_id LEFT JOIN fin_grouping_subtype d ON d.id=b.inv_typ WHERE a.status=1 AND d.status='1' AND (d.lnkwith='Indivisual' OR d.lnkwith='') $orgstmt1 AND b.dc_typ=2 AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE dc_typ=1 $idstmt2))
	    	
            UNION ALL
	    	(SELECT 15 AS usertype, 5 AS type, a.id, b.inv_typ AS userid, d.subtypenm AS username, NULL AS gstin, a.adj_no AS invoice_no, b.dbt AS cr, NULL AS dr, a.entry_date AS createddate FROM adjustment_entry a RIGHT JOIN adjustment_entry_details b ON a.id=b.adj_id LEFT JOIN fin_grouping_subtype d ON d.id=b.inv_typ WHERE a.status=1 AND d.status='1' AND (d.lnkwith='Indivisual' OR d.lnkwith='') $orgstmt1 AND b.dc_typ=1 AND a.id IN(SELECT adj_id FROM adjustment_entry_details WHERE dc_typ=2 $idstmt2))
	    	
            UNION ALL
		    (SELECT 15 AS usertype, 6 AS type, a.id, b.othrhd AS userid, d.subtypenm AS username, NULL AS gstin, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_grouping_subtype d ON d.id=b.othrhd WHERE a.pay_approval_stat='2' AND d.status='1' AND (d.lnkwith='Indivisual' OR d.lnkwith='') $orgstmt5 AND a.trnscto='Others' AND a.trnsc_type='Credit' $idstmt3)
	    	
            UNION ALL
		    (SELECT 15 AS usertype, 6 AS type, a.id, b.othrhd AS userid, d.subtypenm AS username, NULL AS gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_grouping_subtype d ON d.id=b.othrhd WHERE a.pay_approval_stat='2' AND d.status='1' AND (d.lnkwith='Indivisual' OR d.lnkwith='') $orgstmt5 AND a.trnscto='Others' AND a.trnsc_type='Debit' $idstmt3)

            UNION ALL
		    (SELECT 15 AS usertype, 6 AS type, a.id, b.head_id AS userid, d.subtypenm AS username, NULL AS gstin, a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id=b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_grouping_subtype d ON d.id=b.head_id WHERE a.pay_approval_stat='2' AND d.status='1' AND (d.lnkwith='Indivisual' OR d.lnkwith='') $orgstmt5 AND a.trnscto='Patty_Cash' AND a.trnsc_type='Credit' $idstmt66)
	    	
            UNION ALL
		    (SELECT 15 AS usertype, 6 AS type, a.id, b.head_id AS userid, d.subtypenm AS username, NULL AS gstin, a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate FROM fin_payment_entry a INNER JOIN fin_payment_entry_patty_cash b ON a.id=b.parent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id LEFT JOIN fin_grouping_subtype d ON d.id=b.head_id WHERE a.pay_approval_stat='2' AND d.status='1' AND (d.lnkwith='Indivisual' OR d.lnkwith='') $orgstmt5 AND a.trnscto='Patty_Cash' AND a.trnsc_type='Debit' $idstmt66)

	    	
            UNION ALL
	    	(SELECT 15 AS usertype, 7 AS type, a.id, a.opnbalfor AS userid, d.subtypenm AS username, NULL AS gstin, 'Opening Balance' AS invoice_no, CASE WHEN a.amt_type='Credit' THEN ABS(a.opnbalamt) ELSE NULL END AS cr, CASE WHEN a.amt_type='Debit' THEN ABS(a.opnbalamt) ELSE NULL END AS dr, a.opnbal_date AS createddate FROM fin_opening_balance a LEFT JOIN fin_grouping_subtype d ON d.id=a.opnbalfor WHERE a.status='1' AND d.status='1' AND (d.lnkwith='Indivisual' OR d.lnkwith='') $orgstmt4 $idstmt4 AND a.opnbal_date>='$fdts')
	    	
            UNION ALL
	    	(SELECT 15 AS usertype, 10 AS type, a.id, a.epf_employee AS userid, d.subtypenm AS username, NULL AS gstin, 'epf employee' AS invoice_no, NULL AS cr, b.epf AS dr, a.created_on AS createddate FROM hr_employee_salary_processing a RIGHT JOIN hr_employee_salary_report b ON a.id=b.unique_id LEFT JOIN fin_grouping_subtype d ON d.id=a.epf_employee WHERE a.status='1' AND d.status='1' AND (d.lnkwith='Indivisual' OR d.lnkwith='') $orgstmt10 AND a.f_appr='3' AND b.epf>0 $idstmt5)
	    	
            UNION ALL
	    	(SELECT 15 AS usertype, 11 AS type, a.id, a.esi_employee AS userid, d.subtypenm AS username, NULL AS gstin, 'esi employee' AS invoice_no, NULL AS cr, b.esi_emye AS dr, a.created_on AS createddate FROM hr_employee_salary_processing a RIGHT JOIN hr_employee_salary_report b ON a.id=b.unique_id LEFT JOIN fin_grouping_subtype d ON d.id=a.esi_employee WHERE a.status='1' AND d.status='1' AND (d.lnkwith='Indivisual' OR d.lnkwith='') $orgstmt10 AND a.f_appr='3' AND b.esi_emye>0 $idstmt6)
	    	
            UNION ALL
	    	(SELECT 15 AS usertype, 12 AS type, a.id, a.esi_employer AS userid, d.subtypenm AS username, NULL AS gstin, 'esi employer' AS invoice_no, NULL AS cr, b.esi_empr AS dr, a.created_on AS createddate FROM hr_employee_salary_processing a RIGHT JOIN hr_employee_salary_report b ON a.id=b.unique_id LEFT JOIN fin_grouping_subtype d ON d.id=a.esi_employer WHERE a.status='1' AND d.status='1' AND (d.lnkwith='Indivisual' OR d.lnkwith='') $orgstmt10 AND a.f_appr='3' AND b.esi_empr>0 $idstmt7)
		) results
		ORDER BY createddate ASC");
    $credcnt = mysqli_num_rows($ledgrres);
    $finreport = array();
    while ($ledgrrec = mysqli_fetch_assoc($ledgrres)) {
        $usertype = $ledgrrec['usertype'];
        $username = ucwords(strtolower(trim($ledgrrec['username'])));
        if ($username != "") $finreport[$username][] = $ledgrrec;
    }
    //echo"<br><pre>";print_r($finreport);echo"</pre>";
    ksort($finreport); ?>
    <style type="text/css">
        table {
            border-collapse: collapse;
            font-size: 12px;
        }

        table,
        td,
        th {
            border: 1px solid lightgrey;
        }

        table>tbody>tr>td {
            padding-top: 15px !important;
            padding-bottom: 15px !important;
        }
    </style>

    <div id="page_print">
        <div id="print_header"></div>
        <div id="print_body">
            <div class="full_page">
                <table width="100%">
                    <thead>
                        <tr>
                            <td colspan="6" align="center"><strong>General Ledger Finance Report</strong></td>
                        </tr>
                        <tr>
                            <td colspan="2" align="center"><strong>Period : </strong><?= $fmdate ?> to <?= $todate ?> </td>
                            <td colspan="4" align="center"><strong>Organisation : </strong><?= $orgnname ?></td>
                        </tr>
                        <tr class="info">
                            <th>S/N</th>
                            <th>Name</th>
                            <th style="text-align: right;">Opening Balance</th>
                            <th style="text-align: right;">Total Debit</th>
                            <th style="text-align: right;">Total Credit</th>
                            <th style="text-align: right;">Closing Balance</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        //=========general ledger report==========
                        $sl = 0;
                        $all_obamnt = 0;
                        $all_dramnt = 0;
                        $all_cramnt = 0;
                        $all_cbamnt = 0;
                        $hdname = "General Ledger";
                        foreach ($finreport as $usrnm => $usrdtl) {
                            $usrid = $usrdtl[0]['userid'];
                            $sl++;
                            $tot_cr = 0;
                            $tot_db = 0;
                            if ($orgns == 1000) {
                                $opnbalamt = $db->shownamefromidAlt("opnbalamt", "fin_opening_balance", "opnbalfor=$usrid AND opnbal_date<'$fdts'");
                            } else {
                                $opnbalamt = $db->shownamefromidAlt("opnbalamt", "fin_opening_balance", "opnbalfor=$usrid AND orgnsn=$orgns AND opnbal_date<'$fdts'");
                            }
                            if ($opnbalamt == "") $opnbalamt = 0;
                            $opening_balamnt = $opnbalamt;
                            foreach ($usrdtl as $usrrec) {

                                //==========conditions============
                                $ledg = $usrrec;
                                $adjid = $ledg['id'];
                                $gstin = $ledg['gstin'];
                                //========for Adjustment entry========
                                if ($ledg['type'] == 5) {
                                    if ($ledg['dr'] != NULL) {
                                        $dbcnt = $db->shownamefromidAlt("count(id)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=1");
                                        if ($dbcnt > 1) {
                                            $ledg['dr'] = $db->shownamefromidAlt("dbt", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=1 AND inv_typ=$usrid");
                                        }
                                    } else if ($ledg['cr'] != NULL) {
                                        $cdcnt = $db->shownamefromidAlt("count(id)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=2");
                                        if ($cdcnt > 1) {
                                            $ledg['cr'] = $db->shownamefromidAlt("crdt", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=2 AND inv_typ=$usrid");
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
                        ?>
                            <tr>
                                <td><?= $sl ?></td>
                                <td><?= $usrnm ?></td>
                                <td align="right"><img src='images/rupee.png' height='9' class='rpimg'><?= $opening_balamnt ?></td>
                                <td align="right"><img src='images/rupee.png' height='9' class='rpimg'><?= $tot_db ?></td>
                                <td align="right"><img src='images/rupee.png' height='9' class='rpimg'><?= $tot_cr ?></td>
                                <td align="right"><img src='images/rupee.png' height='9' class='rpimg'><?= $closing_balance ?></td>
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
                                <td colspan="2" align="right"><strong>TOTAL</strong></td>
                                <td align="right"><img src='images/rupee.png' height='9' class='rpimg'><strong><?= $all_obamnt ?></strong></td>
                                <td align="right"><img src='images/rupee.png' height='9' class='rpimg'><strong><?= $all_dramnt ?></strong></td>
                                <td align="right"><img src='images/rupee.png' height='9' class='rpimg'><strong><?= $all_cramnt ?></strong></td>
                                <td align="right"><img src='images/rupee.png' height='9' class='rpimg'><strong><?= $all_cbamnt ?></strong></td>
                            </tr>
                        <?php
                        }
                        //exit();
                        //=========general ledger report==========
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php
    $html = ob_get_contents();
    ob_end_clean();
    $mpdf->WriteHTML($html);
    $mpdf->Output('genldgr_fin_rep_' . time() . '.pdf', 'I');
    exit();
} else if (isset($_POST['action']) && $_POST['action'] == "translist4ledger") {
    include_once("../mpdf/mpdf/mpdf.php");
    $mpdf = $mpdf = new mPDF('c', '', 0, 'Arial', 5, 5, 8, 8, 5, 5, 'P');
    $mpdf->setFooter('{PAGENO}');
    ob_start();

    $orgns = $_REQUEST['organisation_id'];
    $fmdate = $_REQUEST['frm_date'];
    $fdts = date("Y-m-d", strtotime($fmdate));
    $todate = $_REQUEST['t_date'];
    $tdts = date("Y-m-d", strtotime($todate));
    $custid = $_REQUEST['c_id'];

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
        $orgnname = shownamefromidAlt($con, "organisation", "prj_organisation", "id=$orgns");
    }

    //==========details===============
    $ledgrres = mysqli_query($con, "SELECT *
                FROM (
                        SELECT 3 AS usertype, 1 AS type, a.id, a.transporter AS userid, c.transport_name AS username, c.gstin,
                                a.invno AS invoice_no, SUM(b.totalamnt) AS cr, NULL AS dr, a.userdate AS createddate
                        FROM transport_entry a
                        RIGHT JOIN transport_details b ON a.id = b.trans_inv_id
                        LEFT JOIN prj_transport c ON c.id = a.transporter
                        WHERE a.status = '1' AND c.tport_status = '1' $orgstmt $idstmt
                        GROUP BY a.id

                        UNION ALL
                        SELECT 3 AS usertype, 2 AS type, b.id, b.user_id, d.transport_name AS username, d.gstin,
                                b.debit_note_no AS invoice_no, NULL AS cr, b.total_amt AS dr, b.return_date AS createddate
                        FROM debit_notes b
                        RIGHT JOIN debit_note_items c ON b.id = c.debitnote_id
                        LEFT JOIN prj_transport d ON d.id = b.user_id
                        WHERE b.user_type = 3 AND d.tport_status = '1' $orgstmt3 $idstmt2 AND b.status = 1
                        GROUP BY b.user_id

                        UNION ALL

                        SELECT 3 AS usertype, 3 AS type, b.id, a.expense_reasons_subgroup, d.transport_name AS username, d.gstin,
                                b.ref_no AS invoice_no, NULL AS cr, a.amount AS dr, a.exp_dt AS createddate
                        FROM exp_journal_expenditure a
                        LEFT JOIN exp_journal_entry b ON a.journal_id = b.id
                        LEFT JOIN prj_transport d ON d.id = a.expense_reasons_subgroup
                        WHERE d.tport_status = '1' AND b.finl_aprvl = '1' AND a.expense_reasons = 3 $orgstmt2 $idstmt3

                        UNION ALL

                        SELECT 3 AS usertype, 5 AS type, a.id, c.nm, d.transport_name, d.gstin,
                                a.adj_no AS invoice_no, NULL AS cr, c.dbt AS dr, a.entry_date AS createddate
                        FROM adjustment_entry a
                        LEFT JOIN adjustment_entry_details c ON c.adj_id = a.id
                        LEFT JOIN prj_transport d ON c.nm = d.id
                        WHERE a.status = 1 $orgstmt1 AND c.dc_typ = 1 AND c.inv_typ = 3 $idstmt4

                        UNION ALL

                        SELECT 3 AS usertype, 5 AS type, a.id, c.nm, d.transport_name, d.gstin,
                                a.adj_no AS invoice_no, c.crdt AS cr, NULL AS dr, a.entry_date AS createddate
                        FROM adjustment_entry a
                        LEFT JOIN adjustment_entry_details c ON c.adj_id = a.id
                        LEFT JOIN prj_transport d ON c.nm = d.id
                        WHERE a.status = 1 $orgstmt1 AND c.dc_typ = 2 AND c.inv_typ = 3 $idstmt4

                        UNION ALL

                        SELECT 3 AS usertype, 6 AS type, a.id, b.trnsprtrnm, d.transport_name AS username, d.gstin,
                                a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate
                        FROM fin_payment_entry a
                        INNER JOIN fin_payment_entry_transporter b ON a.id = b.payent_id
                        INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
                        LEFT JOIN prj_transport d ON d.id = b.trnsprtrnm
                        WHERE a.pay_approval_stat = '2' AND d.tport_status = '1' $orgstmt5 $idstmt5 AND a.trnsc_type = 'Credit'

                        UNION ALL

                        SELECT 3 AS usertype, 6 AS type, a.id, b.trnsprtrnm, d.transport_name AS username, d.gstin,
                                a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate
                        FROM fin_payment_entry a
                        INNER JOIN fin_payment_entry_transporter b ON a.id = b.payent_id
                        INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
                        LEFT JOIN prj_transport d ON d.id = b.trnsprtrnm
                        WHERE a.pay_approval_stat = '2' AND d.tport_status = '1' $orgstmt5 $idstmt5 AND a.trnsc_type = 'Debit'

                        UNION ALL

                        SELECT 3 AS usertype, 6 AS type, a.id, b.particlr, d.transport_name AS username, d.gstin,
                                a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate
                        FROM fin_payment_entry a
                        INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id
                        INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
                        LEFT JOIN prj_transport d ON d.id = b.particlr
                        WHERE a.pay_approval_stat = '2' AND d.tport_status = '1' $orgstmt5 $idstmt6
                                AND a.trnscto = 'Others' AND a.trnsc_type = 'Credit' AND b.othrhd = 3

                        UNION ALL

                        SELECT 3 AS usertype, 6 AS type, a.id, b.particlr, d.transport_name AS username, d.gstin,
                                a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate
                        FROM fin_payment_entry a
                        INNER JOIN fin_payment_entry_others b ON a.id = b.payent_id
                        INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
                        LEFT JOIN prj_transport d ON d.id = b.particlr
                        WHERE a.pay_approval_stat = '2' AND d.tport_status = '1' $orgstmt5 $idstmt6
                                AND a.trnscto = 'Others' AND a.trnsc_type = 'Debit' AND b.othrhd = 3

                        UNION ALL
                        SELECT 3 AS usertype, 6 AS type, a.id, b.payment_creditor, d.transport_name AS username, d.gstin,
                                a.pmt_no AS invoice_no, c.transac_amt AS cr, NULL AS dr, c.transac_dt AS createddate
                        FROM fin_payment_entry a
                        INNER JOIN fin_payment_entry_patty_cash b ON a.id = b.parent_id
                        INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
                        LEFT JOIN prj_transport d ON d.id = b.payment_creditor
                        WHERE a.pay_approval_stat = '2' AND d.tport_status = '1' $orgstmt5 $idstmt6
                                AND a.trnscto = 'Patty_Cash' AND a.trnsc_type = 'Credit' AND b.head_id IN ('3')

                        UNION ALL

                        SELECT 3 AS usertype, 6 AS type, a.id, b.payment_creditor, d.transport_name AS username, d.gstin,
                                a.pmt_no AS invoice_no, NULL AS cr, c.transac_amt AS dr, c.transac_dt AS createddate
                        FROM fin_payment_entry a
                        INNER JOIN fin_payment_entry_patty_cash b ON a.id = b.parent_id
                        INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id
                        LEFT JOIN prj_transport d ON d.id = b.payment_creditor
                        WHERE a.pay_approval_stat = '2' AND d.tport_status = '1' $orgstmt5 $idstmt6
                                AND a.trnscto = 'Patty_Cash' AND a.trnsc_type = 'Debit' AND b.head_id IN ('3')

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
                        (SELECT 3 AS usertype, 35 AS type, a.id, a.`penalty_hldr_name` AS userid, d.`transport_name` AS username, d.`gstin`, a.`request_no` AS invoice_no, NULL AS cr, a.total_pnlty_impse AS dr, DATE_FORMAT(a.created_on, '%Y-%m-%d') AS createddate FROM prj_penalty_dtls a INNER JOIN prj_transport d ON (a.penalty_hldr_name = d.id) WHERE a.party_name='3' AND a.status='1' $orgstmt75 $idstmt75 )

                        
                        UNION ALL
                        (SELECT 3 AS usertype, 45 AS type, f.`id`, a.`penalty_hldr_name` AS userid, d.`transport_name` AS username, d.`gstin`, f.`pnlty_rqst_no` AS invoice_no, f.wvoff_rqst_amnt AS cr, NULL AS dr, DATE_FORMAT(f.created_on, '%Y-%m-%d') AS createddate FROM prj_waveoff f INNER JOIN prj_penalty_dtls a ON f.pnlty_id = a.id AND a.party_name = '3' INNER JOIN prj_transport d ON a.penalty_hldr_name = d.id WHERE f.status='1' $orgstmt87 $idstmt87 )
                        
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
    ksort($finreport); ?>
    <style type="text/css">
        table {
            border-collapse: collapse;
            font-size: 12px;
        }

        table,
        td,
        th {
            border: 1px solid lightgrey;
        }

        table>tbody>tr>td {
            padding-top: 15px !important;
            padding-bottom: 15px !important;
        }
    </style>

    <div id="page_print">
        <div id="print_header"></div>
        <div id="print_body">
            <div class="full_page">
                <table width="100%">
                    <thead>
                        <tr>
                            <td colspan="11" align="center"><strong>Transporter Finance Report</strong></td>
                        </tr>
                        <tr>
                            <td colspan="7" align="center"><strong>Period : </strong><?php echo $fmdate; ?> to <?php echo $todate; ?> </td>
                            <td colspan="4" align="center"><strong>Organisation : </strong><?php echo $orgnname; ?></td>
                        </tr>
                        <tr class="info">
                            <th>S/N</th>
                            <th>Name</th>
                            <th>Status</th>
                            <th>Head</th>
                            <th>GSTIN</th>
                            <th>PAN</th>
                            <th>Billing State</th>
                            <th style="text-align: right;">Opening Balance</th>
                            <th style="text-align: right;">Total Debit</th>
                            <th style="text-align: right;">Total Credit</th>
                            <th style="text-align: right;">Closing Balance</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        //=========transport report==========
                        $sl = 0;
                        $all_obamnt = 0;
                        $all_dramnt = 0;
                        $all_cramnt = 0;
                        $all_cbamnt = 0;
                        $hdname = "Transport";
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
                                //$usrnm=$ledg['username'];
                                $gstin = $ledg['gstin'];
                                //$createddate=$ledg['createddate'];
                                //echo"adjid=".$adjid;
                                //$aeinvtyp=$ledg['invtype'];
                                //$aesupid=$ledg['particulars'];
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
                            $opening_balamnt = number_format((float)$opening_balamnt, 2, '.', '');
                            $tot_db = number_format((float)$tot_db, 2, '.', '');
                            $tot_cr = number_format((float)$tot_cr, 2, '.', '');
                            $closing_balance = number_format((float)$closing_balance, 2, '.', '');

                            $custqry = mysqli_query($con, "SELECT x.transport_name, x.pan, IFNULL(y.sname, 'NA') AS state_name, x.tport_status FROM prj_transport x LEFT JOIN prj_state y ON x.bilstate = y.id WHERE x.id='$usrid' LIMIT 1") or die(mysqli_error($con));
                            if ($custrec = mysqli_fetch_assoc($custqry)) {
                                $display_text = ucwords(strtolower($custrec['transport_name']));
                                $panNumber = !empty($custrec['pan']) ? strtoupper($custrec['pan']) : 'Not Available';
                                $state_name = ucwords(strtolower($custrec['state_name']));
                                $status_text = ($custrec['tport_status'] == 1) ? "" : "Inactive / Not Verified";
                            }
                        ?>
                            <tr>
                                <td><?php echo $sl; ?></td>
                                <td><?php echo $display_text; ?></td>
                                <td><?php echo $status_text; ?></td>
                                <td><?php echo $hdname; ?></td>
                                <td><?php echo $gstin; ?></td>
                                <td><?php echo $panNumber; ?></td>
                                <td><?php echo $state_name; ?></td>
                                <td align="right"><img src='images/rupee.png' height='9' class='rpimg'><?php echo $opening_balamnt; ?></td>
                                <td align="right"><img src='images/rupee.png' height='9' class='rpimg'><?php echo $tot_db; ?></td>
                                <td align="right"><img src='images/rupee.png' height='9' class='rpimg'><?php echo $tot_cr; ?></td>
                                <td align="right"><img src='images/rupee.png' height='9' class='rpimg'><?php echo $closing_balance; ?></td>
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
                                <td colspan="7" align="right"><strong>TOTAL</strong></td>
                                <td align="right"><img src='images/rupee.png' height='9' class='rpimg'><strong><?= $all_obamnt ?></strong></td>
                                <td align="right"><img src='images/rupee.png' height='9' class='rpimg'><strong><?= $all_dramnt ?></strong></td>
                                <td align="right"><img src='images/rupee.png' height='9' class='rpimg'><strong><?= $all_cramnt ?></strong></td>
                                <td align="right"><img src='images/rupee.png' height='9' class='rpimg'><strong><?= $all_cbamnt ?></strong></td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php
    $html = ob_get_contents();
    ob_end_clean();
    $mpdf->WriteHTML($html);
    $mpdf->Output('trns_fin_rep_' . time() . '.pdf', 'I');
    exit();
} else if (isset($_POST['action']) && $_POST['action'] == "emplist4ledgr") {
    include_once('../mpdf/mpdf/vendor/autoload.php');
    $mpdf = new \Mpdf\Mpdf([
    'mode' => 'c',
    'format' => 'A4',
    'default_font_size' => 15,
    'default_font' => 'Arial',
    'margin_left' => 15,
    'margin_right' => 15,
    'margin_top' => 16,
    'margin_bottom' => 16,
    'margin_header' => 9,
    'margin_footer' => 9,
    'orientation' => 'P'
]);
    $mpdf->setFooter('{PAGENO}');
    ob_start();

    $orgns = $_REQUEST['organisation_id'];
    $fmdate = $_REQUEST['frm_date'];
    $fdts = date("Y-m-d", strtotime($fmdate));
    $todate = $_REQUEST['t_date'];
    $tdts = date("Y-m-d", strtotime($todate));
    $custid = $_REQUEST['c_id'];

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
    ksort($finreport); ?>
    <style type="text/css">
        table {
            border-collapse: collapse;
            font-size: 12px;
        }

        table,
        td,
        th {
            border: 1px solid lightgrey;
        }

        table>tbody>tr>td {
            padding-top: 15px !important;
            padding-bottom: 15px !important;
        }
    </style>

    <div id="page_print">
        <div id="print_header"></div>
        <div id="print_body">
            <div class="full_page">
                <table width="100%">
                    <thead>
                        <tr>
                            <td colspan="10" align="center"><strong>Employee's Finance Report</strong></td>
                        </tr>
                        <tr>
                            <td colspan="6" align="center"><strong>Period : </strong><?= $fmdate ?> to <?= $todate ?> </td>
                            <td colspan="4" align="center"><strong>Organisation : </strong><?= $orgnname ?></td>
                        </tr>
                        <tr class="info">
                            <th>S/N</th>
                            <th>Name</th>
                            <th>Status</th>
                            <th>Head</th>
                            <th>PAN</th>
                            <th>Other Details</th>
                            <th style="text-align: right;">Opening Balance</th>
                            <th style="text-align: right;">Total Debit</th>
                            <th style="text-align: right;">Total Credit</th>
                            <th style="text-align: right;">Closing Balance</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        //=========employee report==========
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
                                $opnbalamt = $db->shownamefromidAlt("opnbalamt", "fin_opening_balance", "seltypname=$usrid AND opnbalfor=$usertype AND opnbal_date<'$fdts'");
                            } else {
                                $opnbalamt = $db->shownamefromidAlt("opnbalamt", "fin_opening_balance", "seltypname=$usrid AND opnbalfor=$usertype AND orgnsn=$orgns AND opnbal_date<'$fdts'");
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
                                        $dbcnt = $db->shownamefromidAlt("count(id)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=1");
                                        if ($dbcnt > 1) {
                                            $ledg['dr'] = $db->shownamefromidAlt("dbt", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=1 AND inv_typ=$usertype AND nm=$usrid");
                                        }
                                    } elseif (!empty($ledg['cr'])) {
                                        $cdcnt = $db->shownamefromidAlt("count(id)", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=2");
                                        if ($cdcnt > 1) {
                                            $ledg['cr'] = $db->shownamefromidAlt("crdt", "adjustment_entry_details", "adj_id=$adjid AND dc_typ=2 AND inv_typ=$usertype AND nm=$usrid");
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

                            $display_text = '';
                            $status_text = '';
                            $state_name = '';
                            $data = $db->getAllemployeedetailsRspDown($usrid);
                            if (!empty($data)) {
                                $display_text = $data['name'];
                                $status_text  = $data['status'];
                                $state_name   = $data['details'];
                            }
                            if ($display_text == '') {
                                $display_text = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$usrid");
                            }

                            $panNumber = ''
                        ?>
                            <tr>
                                <td><?php echo $sl; ?></td>
                                <td><?php echo $display_text; ?></td>
                                <td><?php echo $status_text; ?></td>
                                <td><?php echo $hdname; ?></td>
                                <td><?php echo $panNumber; ?></td>
                                <td><?php echo $state_name; ?></td>
                                <td align="right"><img src='images/rupee.png' height='9' class='rpimg'><?php echo $opening_balamnt; ?></td>
                                <td align="right"><img src='images/rupee.png' height='9' class='rpimg'><?php echo $tot_db; ?></td>
                                <td align="right"><img src='images/rupee.png' height='9' class='rpimg'><?php echo $tot_cr; ?></td>
                                <td align="right"><img src='images/rupee.png' height='9' class='rpimg'><?php echo $closing_balance; ?></td>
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
                                <td colspan="6" align="right"><strong>TOTAL</strong></td>
                                <td align="right"><img src='images/rupee.png' height='9' class='rpimg'><strong><?php echo $all_obamnt; ?></strong></td>
                                <td align="right"><img src='images/rupee.png' height='9' class='rpimg'><strong><?php echo $all_dramnt; ?></strong></td>
                                <td align="right"><img src='images/rupee.png' height='9' class='rpimg'><strong><?php echo $all_cramnt; ?></strong></td>
                                <td align="right"><img src='images/rupee.png' height='9' class='rpimg'><strong><?php echo $all_cbamnt; ?></strong></td>
                            </tr>
                        <?php
                        }
                        //=========employee report==========
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php
    $html = ob_get_contents();
    ob_end_clean();
    $mpdf->WriteHTML($html);
    $mpdf->Output('emp_fin_rep_' . time() . '.pdf', 'I');
    exit();
} else if (isset($_POST['action']) && $_POST['action'] == "vend_inv_dtl") {
    $dispatchid = $_REQUEST['dispatchid'];
    $usrtype = $_REQUEST['usrtype'];
    if ($usrtype == 1) $user_type_name = "Supplier";
    else if ($usrtype == 2) { //Vendor
        $user_type_name = "Vendor";
        $disquery = $db->getRecordsfromDatabase("vendornm AS user_id,billstate,org,invno,userdt AS inv_date,cdt AS entry_date,status,empcode AS created_by,is_tds,trs,tprs,trspamnt", "fin_voucher", "id=$dispatchid", "", "");
        $disitmqry = $db->getRecordsfromDatabase("a.qty,a.rt,a.igst,a.cgst,a.sgst,a.amnt AS taxable_amt,a.igstamnt,a.cgstamnt,a.sgstamnt,a.totl AS tot_amt,b.spname AS mat_name", "fin_voucher_details a LEFT JOIN prj_subproject b ON a.subproj=b.id", "a.voucher_id=$dispatchid", "a.id DESC", "");
    } else if ($usrtype == 3) { //transporter
        $user_type_name = "Transporter";
        $disquery = $db->getRecordsfromDatabase("transporter AS user_id,billstate,org,invno,userdate AS inv_date,cdat AS entry_date,status,empcode AS created_by,project,subproj,descpp,descp_commr,descp_fin", "transport_entry", "id=$dispatchid", "", "");
        $disitmqry = $db->getRecordsfromDatabase("a.hsn,a.qty,a.rt,a.igst,a.cgst,a.sgst,a.amnt AS taxable_amt,a.igstamnt,a.cgstamnt,a.sgstamnt,a.totalamnt AS tot_amt,b.subtypenm AS mat_name", "transport_details a LEFT JOIN fin_grouping_subtype b ON a.transportig_charg=b.id", "a.trans_inv_id=$dispatchid", "a.id DESC", "");
    } else if ($usrtype == 4) $user_type_name = "Employee";
    else if ($usrtype == 11) $user_type_name = "Customer";
    //$is_tcs=$db->shownamefromidAlt("is_tcs","fin_inv_proc_supplier","id=$dispatchid");
    //if($is_tcs==1)$billed_tcs=$db->shownamefromidAlt("billed_tcs","fin_inv_proc_supplier_tcs","sup_id=$dispatchid");
    //else $billed_tcs='0.00';
    // echo"<br>is_tcs=".$is_tcs;
    // echo"<br>billed_tcs=".$billed_tcs;
    //$disquery=$db->getRecordsfromDatabase("*","fin_voucher","id=$dispatchid","","");
    //$disitmqry=$db->getRecordsfromDatabase("a.*,b.spname","fin_voucher_details a LEFT JOIN prj_subproject b ON a.subproj=b.id","voucher_id=$dispatchid","id DESC","");
    $disitemcnt = $disitmqry->num_rows;
    if ($disitemcnt > 0) {
        while ($disrec = $disquery->fetch_assoc()) {
            //$user_id=$disrec['user_id'];
            //$joborder=$disrec['joborder'];
            //$projnm=$disrec['projnm'];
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
            if ($status == 3) {
                $stname = "Final Approved";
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

            /*$compdtlqry2=$db->getRecordsfromDatabase("vendor_name,vendor_address,tin_no","prj_vendor","id=$vendornm","","");
            while($compdtlrec2=$compdtlqry2->fetch_assoc()){
                $vendor_name=$compdtlrec2['vendor_name'];
                $vendor_address=$compdtlrec2['vendor_address'];
                $tin_no=$compdtlrec2['tin_no'];
            }*/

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
                //$pname=$db->shownamefromidAlt("pname","prj_project","id=$project");
                $sproname = $db->shownamefromidAlt("spname", "prj_subproject", "id=$subproj");
                $sproname = ucwords(strtolower($sproname));
                //$pname=ucwords(strtolower($pname));
            }

            //$orgstatename=$db->shownamefromidAlt("sname","prj_state","id=$sid");
            $fullname = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$created_by");
            //$custstname=$db->shownamefromidAlt("sname","crmwtp_state","id=$bilstate");
            $organisation = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$org_id");
        }
        $msgg .= "
        <html>
            <head>
                <style type='text/css'>
                    table, td, th{border: 0.1mm solid #c6bcbc;border-collapse: collapse;padding:5px;font-size:11px;}
                    .alright{text-align: right;}
                    .addrs{width: 350px;word-wrap: break-word;vertical-align: top;}
                    .addrs2{width: 190px;word-wrap: break-word;vertical-align: top;}
                    .addrs3{width: 210px;word-wrap: break-word;vertical-align: top;}
                    .addrs4{width: 50px;word-wrap: break-word;vertical-align: top;}
                    .rpimg{padding-top:2px;}
                </style>
            </head>
            <body style='font-family:Helvetica, Arial, sans-serif !important;'>";
        $msgg .= "
                <table align='center' style='width:570px;background-color:#EFEFEF;'>
                    <thead>
                        <tr><td colspan='9' align='center'><strong>Invoice Details</strong></td></tr>
                        <tr>
                            <td colspan='3' class='addrs2'>
                                <strong>Invoice No : </strong>$invoice_no<br>
                                <strong>Invoice Date : </strong>$format_invoice_date<br>
                                <strong>Entered By : </strong>$fullname<br>
                                <strong>Entry Date : </strong>$format_entry_date
                            </td>
                            <td colspan='3' class='addrs2'>
                                <strong>Organisation</strong><br>
                                $organisation<br>$orgaddress<br>
                                <strong>GST No : </strong>$org_gst
                            </td>
                            <td colspan='3' class='addrs3'>
                                <strong>$user_type_name</strong><br>
                                $vendor_name<br>$vendor_address<br>
                                <strong>GST No : </strong>$tin_no
                            </td>                           
                        </tr>
                        <tr><td colspan='9' align='center'><strong>Transaction Details</strong></td></tr>
                        <tr class='success'>
                            <th align='center'>S/N</th>
                            <th class='addrs4'>Particulars</th>
                            <th class='alright'>Quantity</th>
                            <th class='alright'>Rate per<br>Quantity</th>
                            <th class='alright'>Taxable Value</th>
                            <th class='alright'>IGST</th>
                            <th class='alright'>CGST</th>
                            <th class='alright'>SGST</th>
                            <th class='alright'>Amount</th>
                        </tr>
                    </thead>
                    <tbody>";
        $sl = 0;
        $tot_inv_val = 0;

        if ($disitemcnt > 0) {
            $tot_taxable = 0;
            $tot_igst = 0;
            $tot_cgst = 0;
            $tot_sgst = 0;
            $tot_gst = 0;
            while ($disitemrec = $disitmqry->fetch_assoc()) {
                $spname = $disitemrec['mat_name'];
                $spname = ucwords(strtolower($spname));
                $dispqnty = $disitemrec['qty'];
                //$uom=$disitemrec['uom'];
                //$hsn=$disitemrec['hsn'];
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
                $msgg .= "
                                <tr>
                                    <td align='center'>$sl</td>
                                    <td class='addrs4'>$spname</td>
                                    <td class='alright'>$dispqnty</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$rate_per_qty</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$disp_qty_amt</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>";
                if ($igst > 0) $msgg .= $igst_amnt . '<br>@' . (int)$igst . '%';
                else $msgg .= $igst;
                $msgg .= "</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>";
                if ($cgst > 0) $msgg .= $cgst_amnt . '<br>@' . (int)$cgst . '%';
                else $msgg .= $cgst;
                $msgg .= "</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>";
                if ($sgst > 0) $msgg .= $sgst_amnt . '<br>@' . (int)$sgst . '%';
                else $msgg .= $sgst;
                $msgg .= "</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$total</td>
                                </tr>";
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
            $msgg .= "
                            <tr>
                                <td colspan='4' class='alright'><strong>Total</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_taxable</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_igst</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_cgst</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_sgst</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_qnt_frmt</strong></td>
                            </tr>
                            <tr>
                                <td colspan='8' class='alright'><strong>Total Taxable</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_taxable</strong></td>
                            </tr>
                            <tr>
                                <td colspan='8' class='alright'><strong>Total GST</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_gst</strong></td>
                            </tr>";
            if ($is_tcs > 0) {
                $msgg .= "<tr>
                                    <td colspan='8' class='alright'><strong>TCS</strong></td>
                                    <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$billed_tcs</strong></td>
                                </tr>";
            }
            $msgg .= "
                            <tr>
                                <td colspan='8' class='alright'><strong>Total Amount</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_qnt_frmt2</strong></td>
                            </tr>";

            if ($is_tds == 1) {
                $msgg .= "
                                <tr>
                                    <td colspan='8' class='alright'><strong>$subtypenm @ $tprs %</strong></td>
                                    <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$trspamnt</strong></td>
                                </tr>";
            }

            $msgg .= "<tr>
                                <td colspan='9' class='alright' style='padding-top:10px;'><strong>For $organisation</strong>
                                    <div style='margin-bottom:80px;margin-top:10px;'></div>
                                    <div style='margin-bottom:10px;'></div>
                                    <p>Authorised Signatory</p>
                                </td>
                            </tr>";
        } else {
            $msgg .= "
                            <tr>
                                <td colspan='9' align='center'>
                                    <strong style='color:red;'>! No Record Found</strong>
                                </td>
                            </tr>";
        }
        $msgg .= "
                    </tbody>
                </table>
            </body>
        </html>";

        //echo $msgg;exit();

        if ($invoice_no == "") $pdfname = "vendor_inv_" . time();
        else $pdfname = $invoice_no;
    }
} else if (isset($_POST['action']) && $_POST['action'] == "vDbnDtl") {

    $debid = $_REQUEST['debid'];
    $dn_type = $_REQUEST['dn_type'];
    if ($dn_type == 1) $dbtpe = "Quantity Return";
    else if ($dn_type == 2) $dbtpe = "Rate difference";
    else if ($dn_type == 3) $dbtpe = "Cash Discount";
    $usrtype = $_REQUEST['usrtype'];
    if ($usrtype == 1) {
        $colsppn = 11;
        $colsppn2 = 4;
        $user_type_name = "Supplier";
    } else if ($usrtype == 2) {
        $colsppn = 10;
        $colsppn2 = 3;
        $user_type_name = "Vendor";
    } else if ($usrtype == 3) {
        $colsppn = 10;
        $colsppn2 = 3;
        $user_type_name = "Transporter";
    }
    if ($dn_type == 3) {
        $colsppn = 7;
        $colsppn2 = 1;
    }
    //else if($usrtype==4)$user_type_name="Employee";
    //else if($usrtype==11)$user_type_name="Customer";
    //$dispatchid = $_REQUEST['dispatchid'];
    $creditqry = $db->getRecordsfromDatabase("*", "debit_note_items", "debitnote_id=$debid", "id ASC", "");
    $crednoteqry = $db->getRecordsfromDatabase("*", "debit_notes", "id=$debid", "", "");
    $credcnt = $creditqry->num_rows;
    //echo"<br>credcnt=".$credcnt;
    if ($credcnt > 0) {
        while ($crenoterec = $crednoteqry->fetch_assoc()) {
            $inv_id = $crenoterec['inv_id'];
            $cn_no = $crenoterec['cn_no'];
            $cust_id = $crenoterec['user_id'];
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
            //==========address================
            if ($usrtype == 1) {
                $suppres = $db->getRecordsfromDatabase("supplier_name,supplier_address,sup_tin_no,bilstate", "prj_supplier", "id=$cust_id", "", "");
                while ($supprec = $suppres->fetch_assoc()) {
                    $user_sid = $supprec['bilstate'];
                    $user_name = $supprec['supplier_name'];
                    $user_address = $supprec['supplier_address'];
                    $gstin = $supprec['sup_tin_no'];
                }
                $invoice_no = $db->shownamefromidAlt("challan_no", "fin_inv_proc_supplier", "id=$inv_id");
                $po_no = $db->shownamefromidAlt("po_no", "fin_inv_proc_supplier", "id=$inv_id");
                $billstate = $db->shownamefromidAlt("sid", "pur_address", "id IN(SELECT bill_addrss_id FROM prj_po_order WHERE po_no = '$po_no')");
                //$billstate=$db->shownamefromidAlt("billstate","fin_voucher","id=$inv_id");
            } else if ($usrtype == 2) {
                $vendres = $db->getRecordsfromDatabase("vendor_name,vendor_address,tin_no,bilstate", "prj_vendor", "id=$cust_id", "", "");
                while ($vendrec = $vendres->fetch_assoc()) {
                    $user_sid = $vendrec['bilstate'];
                    $user_name = $vendrec['vendor_name'];
                    $user_address = $vendrec['vendor_address'];
                    $gstin = $vendrec['tin_no'];
                }
                $invoice_no = $db->shownamefromidAlt("invno", "fin_voucher", "id=$inv_id");
                $billstate = $db->shownamefromidAlt("billstate", "fin_voucher", "id=$inv_id");
            } else if ($usrtype == 3) {
                $transres = $db->getRecordsfromDatabase("transport_name,transport_address,gstin,bilstate", "prj_transport", "id=$cust_id", "", "");
                while ($transrec = $transres->fetch_assoc()) {
                    $user_sid = $transrec['bilstate'];
                    $user_name = $transrec['transport_name'];
                    $user_address = $transrec['transport_address'];
                    $gstin = $transrec['gstin'];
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
        }
        //echo"12121";exit();
        $msgg .= "
        <html>
            <head>
                <style type='text/css'>
                    table, td, th{border: 0.1mm solid #c6bcbc;border-collapse: collapse;padding:5px;font-size:11px;}
                    .alright{text-align: right;}
                    .addrs{width: 350px;word-wrap: break-word;vertical-align: top;}
                    .addrs2{width: 250px;word-wrap: break-word;vertical-align: top;}
                    .addrs3{width: 150px;word-wrap: break-word;vertical-align: top;}
                    .addrs4{width: 100px;word-wrap: break-word;vertical-align: top;}
                    .addrs5{width: 60px;word-wrap: break-word;vertical-align: top;}
                    .rpimg{padding-top:2px;}
                </style>
            </head>
            <body style='font-family:Helvetica, Arial, sans-serif !important;'>";
        $msgg .= "
                <table align='center' style='width:650px;border:1px solid #333; font-family:Helvetica, Arial, sans-serif;'>
                    <thead>
                        <tr><td colspan='$colsppn' align='center'><strong>DEBIT NOTE ($dbtpe)</strong></td></tr>
                        <tr>
                            <td colspan='$colsppn2' class='addrs4'>
                                <strong>Debit Note No : </strong>$cnno<br>
                                <strong>Credit Note No : </strong>$cn_no<br>
                                <strong>Debit Note Date : </strong>$format_return_date<br>
                                <strong>Invoice No : </strong>$invoice_no<br>
                                <strong>Head : </strong>$user_type_name<br>
                                <strong>Entered By : </strong>$fullname<br>";
        if ($usrtype == 3) {
            $msgg .= "<strong>Sub Project : </strong>$subprjname";
        }
        $msgg .= "</td>
                            <td colspan='3' class='addrs3'>
                                <strong>Organisation</strong><br>
                                $organisation<br>$orgaddress<br>
                                <strong>GST No : </strong>$org_gst
                            </td>
                            <td colspan='4' class='addrs2'>
                                <strong>$user_type_name</strong><br>
                                $user_name<br>$user_address<br>
                                <strong>GST No : </strong>$gstin
                            </td>                            
                        </tr>
                        <tr><td colspan='$colsppn' align='center'><strong>Transaction Details</strong></td></tr>
                        <tr class='success'>";
        if ($dn_type == 3) {
            $msgg .= "<th class='addrs5'>Particulars</th>
                                        <th>HSN</th>";
        } else {
            $msgg .= "<th align='center'>S/N</th>";
            if ($usrtype == 1) {
                $msgg .= "<th class='addrs4'>Particulars</th>
                                            <th>HSN</th>
                                            <th>UOM</th>";
            } else if ($usrtype == 2) {
                $msgg .= "<th class='addrs4'>Sub Project</th>
                                            <th class='addrs4'>B.M</th>";
            } else if ($usrtype == 3) {
                $msgg .= "<th class='addrs3'>Transporting</th>
                                            <th>HSN</th>";
            }

            if ($dn_type == 1) {
                $msgg .= "<th class='alright'>Return<br>Qty.</th>
                                            <th class='alright'>Rate<br>per Qty</th>";
            } else if ($dn_type == 2) {
                $msgg .= "<th class='alright'>Qty</th>
                                            <th class='alright'>Rate<br>Diff</th>";
            }
        }
        $msgg .= "<th class='alright'>Taxable Value</th>
                            <th class='alright'>IGST</th>
                            <th class='alright'>CGST</th>
                            <th class='alright'>SGST</th>
                            <th class='alright'>Amount</th>
                        </tr>
                    </thead>
                    <tbody>";
        $sl = 0;
        $tot_qnt = 0;

        if ($credcnt > 0) {
            $tot_taxable = 0;
            $tot_igst = 0;
            $tot_cgst = 0;
            $tot_sgst = 0;
            $tot_gst = 0;
            while ($creditrec = $creditqry->fetch_assoc()) {
                $id = $creditrec['id'];
                $mat_id = $creditrec['mat_id'];
                if ($dn_type == 3) {
                    $model_name = $db->shownamefromidAlt("subtypenm", "fin_grouping_subtype", "id=$mat_id");
                    $hsn = $creditrec['hsn'];
                } else {
                    if ($usrtype == 1) {
                        //$colsppn=11;
                        $model_name = $db->shownamefromidAlt("descp", "fin_inv_proc_meterial", "id=$mat_id");
                        $hsn = $creditrec['hsn'];
                        $uom = $creditrec['uom'];
                    } else if ($usrtype == 2) {
                        //$colsppn=10;
                        $sub_mat_id = $creditrec['sub_mat_id'];
                        $model_name = $db->shownamefromidAlt("spname", "prj_subproject", "id=$mat_id");
                        $sub_model_name = $db->shownamefromidAlt("sub_bms", "prj_sub_bms", "id=$sub_mat_id");
                    } else if ($usrtype == 3) {
                        //$colsppn=10;
                        $model_name = $db->shownamefromidAlt("subtypenm", "fin_grouping_subtype", "id=$mat_id");
                        $hsn = $creditrec['hsn'];
                    }
                    $model_name = ucwords(strtolower($model_name));
                    if ($dn_type == 1) {
                        $ret_qty = $creditrec['ret_qty'];
                        $rate_per_qty = $creditrec['rate_per_qty'];
                    } else if ($dn_type == 2) {
                        $qty = $creditrec['qty'];
                        $rt_diff = $creditrec['rt_diff'];
                    }
                }

                $tot_taxable += $ret_qty_amt = $creditrec['ret_qty_amt'];
                $igst = $creditrec['igst'];
                $cgst = $creditrec['cgst'];
                $sgst = $creditrec['sgst'];
                if ($igst > 0) $igst_amnt = $igst * $ret_qty_amt / 100;
                else $igst_amnt = '0.00';
                if ($cgst > 0) $cgst_amnt = $cgst * $ret_qty_amt / 100;
                else $cgst_amnt = '0.00';
                if ($sgst > 0) $sgst_amnt = $sgst * $ret_qty_amt / 100;
                else $sgst_amnt = '0.00';
                $igst_amnt = number_format((float)$igst_amnt, 2, '.', '');
                $cgst_amnt = number_format((float)$cgst_amnt, 2, '.', '');
                $sgst_amnt = number_format((float)$sgst_amnt, 2, '.', '');
                $tot_igst += $igst_amnt;
                $tot_cgst += $cgst_amnt;
                $tot_sgst += $sgst_amnt;
                $total = $creditrec['total'];
                $tot_qnt += $total;
                $sl++;
                $msgg .= "
                                <tr>";
                if ($dn_type == 3) {
                    $msgg .= "<td class='addrs5'>$model_name</td>
                                            <td>$hsn</td>";
                } else {
                    $msgg .= "<td align='center'>$sl</td>";
                    if ($usrtype == 1) {
                        $msgg .= "<td class='addrs4'>$model_name</td>
                                            <td>$hsn</td>
                                            <td>$uom</td>";
                    } else if ($usrtype == 2) {
                        $msgg .= "<td class='addrs4'>$model_name</td>
                                            <td class='addrs4'>$sub_model_name</td>";
                    } else if ($usrtype == 3) {
                        $msgg .= "<td class='addrs3'>$model_name</td>
                                            <td>$hsn</td>";
                    }
                    if ($dn_type == 1) {
                        $msgg .= "<td class='alright'>$ret_qty</td>
                                            <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$rate_per_qty</td>";
                    } else if ($dn_type == 2) {
                        $msgg .= "<td class='alright'>$qty</td>
                                            <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$rt_diff</td>";
                    }
                }
                $msgg .= "<td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$ret_qty_amt</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>";
                if ($igst > 0) $msgg .= $igst_amnt . '<br>@' . (int)$igst . '%';
                else $msgg .= $igst;
                $msgg .= "</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>";
                if ($cgst > 0) $msgg .= $cgst_amnt . '<br>@' . (int)$cgst . '%';
                else $msgg .= $cgst;
                $msgg .= "</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>";
                if ($sgst > 0) $msgg .= $sgst_amnt . '<br>@' . (int)$sgst . '%';
                else $msgg .= $sgst;
                $msgg .= "</td>
                                    <td class='alright'><img src='images/rupee.png' height='7' class='rpimg'>$total</td>
                                </tr>";
            }
            $colsppn5 = $colsppn - 5;
            $colsppn9 = $colsppn - 1;
            $tot_gst = $tot_igst + $tot_cgst + $tot_sgst;
            $tot_taxable = number_format((float)$tot_taxable, 2, '.', '');
            $tot_igst = number_format((float)$tot_igst, 2, '.', '');
            $tot_cgst = number_format((float)$tot_cgst, 2, '.', '');
            $tot_sgst = number_format((float)$tot_sgst, 2, '.', '');
            $tot_qnt_frmt = number_format((float)$tot_qnt, 2, '.', '');
            $tot_gst = number_format((float)$tot_gst, 2, '.', '');
            $msgg .= "
                            <tr>
                                <td colspan='$colsppn5' class='alright'><strong>Total</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_taxable</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_igst</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_cgst</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_sgst</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_qnt_frmt</strong></td>
                            </tr>
                            <tr>
                                <td colspan='$colsppn9' class='alright'><strong>Total Taxable</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_taxable</strong></td>
                            </tr>
                            <tr>
                                <td colspan='$colsppn9' class='alright'><strong>Total GST</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_gst</strong></td>
                            </tr>
                            <tr>
                                <td colspan='$colsppn9' class='alright'><strong>Total Amount</strong></td>
                                <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_qnt_frmt</strong></td>
                            </tr>
                            <tr>
                                <td colspan='$colsppn' class='alright' style='padding-top:10px;'><strong>For $organisation</strong>
                                    <div style='margin-bottom:80px;margin-top:10px;'></div>
                                    <div style='margin-bottom:10px;'></div>
                                    <p>Authorised Signatory</p>
                                </td>
                            </tr>";
        } else {
            $msgg .= "
                            <tr>
                                <td colspan='$colsppn' align='center'>
                                    <strong style='color:red;'>! No Record Found</strong>
                                </td>
                            </tr>";
        }
        $msgg .= "
                    </tbody>
                </table>
            </body>
        </html>";

        //echo $msgg;exit();

        if ($creditnote_no == "") $pdfname = $user_type_name . "_dbn_" . time();
        else $pdfname = $creditnote_no;
    }
} else if (isset($_POST['action']) && $_POST['action'] == "vendexpdtl") {
    $type = $_REQUEST['type'];
    $expid = $_REQUEST['expid'];
    $usrtype = $_REQUEST['usrtype'];
    if ($usrtype == 1) $user_type_name = "Supplier";
    else if ($usrtype == 2) $user_type_name = "Vendor";
    else if ($usrtype == 3) $user_type_name = "Transporter";
    else if ($usrtype == 4) $user_type_name = "Employee";
    else if ($usrtype == 11) $user_type_name = "Customer";

    //if($usrtype==4)$typee="Invoice";
    //else $typee="Expense";
    if ($usrtype == 4 && $type == 1) $typee = "Invoice";
    else if ($usrtype == 4 && $type == 2) $typee = "Payment";
    else $typee = "Expense";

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
            $return_date = $crenoterec['dt'];
            $to_org_id = $crenoterec['organisation'];
            $projectid = $crenoterec['project'];
            //$subproject=$crenoterec['subproject'];
            $status = $crenoterec['finl_aprvl'];
            $created_by = $crenoterec['entered_by'];
            $format_return_date = date("d M Y", strtotime($return_date));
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

        $msgg .= "
        <html>
            <head>
                <style type='text/css'>
                    table, td, th{border: 0.1mm solid #c6bcbc;border-collapse: collapse;padding:5px;font-size:11px;}
                    .alright{text-align: right;}
                    .addrs{width: 350px;word-wrap: break-word;vertical-align: top;}
                    .addrs2{width: 250px;word-wrap: break-word;vertical-align: top;}
                    .addrs3{width: 150px;word-wrap: break-word;vertical-align: top;}
                    .addrs4{width: 100px;word-wrap: break-word;vertical-align: top;}
                    .addrs5{width: 500px;word-wrap: break-word;vertical-align: top;}
                    .rpimg{padding-top:2px;}
                </style>
            </head>
            <body style='font-family:Helvetica, Arial, sans-serif !important;'>";
        $msgg .= "
                <table align='center' style='width:650px;border:1px solid #333; background-color:#EFEFEF; font-family:Helvetica, Arial, sans-serif;'>
                    <thead>
                        <tr><td colspan='3' align='center'><strong>$typee Details</strong></td></tr>
                        <tr>
                            <td colspan='3' style='width:650px;'>
                                <table>
                                    <tr>
                                        <td style='width:325px;'>
                                            <strong>Reference No : </strong>$cnno<br>
                                            <strong>Exp Sheet No : </strong>$exp_shtno<br>
                                            <strong>Expense Date : </strong>$format_return_date<br>
                                            <strong>Entered By : </strong>$fullname<br>
                                        </td>
                                        <td style='width:325px;'>
                                            <strong>Organisation : </strong>$organisation<br>
                                            <strong>Project : </strong>$pname<br>
                                            <strong>Expense For : </strong>$exp_for_empname
                                        </td>
                                    </tr>
                                </table>
                            </td>                     
                        </tr>
                        <tr><td colspan='3' align='center'><strong>Transaction Details</strong></td></tr>
                        <tr class='success'>
                            <td style='width:30px;'><strong>S/N</strong></td>
                            <td style='width:520px;'><strong>Expense Reason</strong></td>
                            <td class='alright' style='width:100px;'><strong>Amount</strong></td>
                        </tr>
                    </thead>
                    <tbody>";
        $sl = 0;
        $tot_qnt = 0;

        if ($credcnt > 0) {
            $tot_amnt = 0;
            while ($creditrec = $creditqry->fetch_assoc()) {
                $id = $creditrec['id'];
                $expense_reasons = $creditrec['expense_reasons'];
                $suppid = $creditrec['expense_reasons_subgroup'];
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

                $tot_amnt += $amount = $creditrec['amount'];
                $amount = number_format((float)$amount, 2, '.', '');
                $sl++;
                $msgg .= "<tr>
                                            <td style='width:30px;'>$sl</td>
                                            <td style='width:520px;'>$user_name ($headname)</td>
                                            <td class='alright' style='width:100px;'><img src='images/rupee.png' height='7' class='rpimg'>$amount</td>
                                        </tr>";
            }
            //$tot_gst=$tot_igst+$tot_cgst+$tot_sgst;
            $tot_amnt = number_format((float)$tot_amnt, 2, '.', '');
            $msgg .= "<tr>
                                        <td colspan='2' class='alright'><strong>Total</strong></td>
                                        <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_amnt</strong></td>
                                    </tr>";
        } else {
            $msgg .= "
                            <tr>
                                <td colspan='3' align='center'>
                                    <strong style='color:red;'>! No Record Found</strong>
                                </td>
                            </tr>";
        }
        $msgg .= "
                    </tbody>
                </table>
            </body>
        </html>";
        //echo $msgg;exit();

        if ($exp_no == "") $pdfname = $user_type_name . "_exp_" . $expid;
        else $pdfname = $exp_no;
    }
} else if (isset($_POST['action']) && $_POST['action'] == "vendadjdtl") {
    $adjid = $_REQUEST['adjid'];
    //$dispatchid = $_REQUEST['dispatchid'];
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
            $descp = $crenoterec['descp'];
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

        $msgg .= "
        <html>
            <head>
                <style type='text/css'>
                    table, td, th{border: 0.1mm solid #c6bcbc;border-collapse: collapse;padding:5px;font-size:11px;}
                    .alright{text-align: right;}
                    .addrs{width: 350px;word-wrap: break-word;vertical-align: top;}
                    .addrs2{width: 250px;word-wrap: break-word;vertical-align: top;}
                    .addrs3{width: 150px;word-wrap: break-word;vertical-align: top;}
                    .addrs4{width: 100px;word-wrap: break-word;vertical-align: top;}
                    .addrs5{width: 500px;word-wrap: break-word;vertical-align: top;}
                    .rpimg{padding-top:2px;}
                </style>
            </head>
            <body style='font-family:Helvetica, Arial, sans-serif !important;'>";
        $msgg .= "
                <table align='center' style='width:650px;border:1px solid #333; background-color:#EFEFEF; font-family:Helvetica, Arial, sans-serif;'>
                    <thead>
                        <tr><td colspan='5' align='center'><strong>Adjustment Entry Details</strong></td></tr>
                        <tr>
                            <td colspan='5' style='width:650px;'>
                                <table style='width:650px;'>
                                    <tr>
                                        <td style='width:325px;'>
                                            <strong>Reference No : </strong>$cnno<br>
                                            <strong>Entry Date : </strong>$format_entry_date<br>
                                            <strong>Entered By : </strong>$enterby
                                        </td>
                                        <td style='width:325px;'>
                                            <strong>Organisation : </strong>$organisation
                                        </td>
                                    </tr>
                                </table>
                            </td>                     
                        </tr>
                        <tr><td colspan='5' align='center'><strong>Transaction Details</strong></td></tr>
                        <tr class='success'>
                            <td style='width:20px;'>S/N</td>
                            <td style='width:330px;'>Name</td>
                            <td style='width:140px;' >Head</td>
                            <td style='width:80px;' class='alright'>Debit</td>
                            <td style='width:80px;' class='alright'>Credit</td>
                        </tr>
                    </thead>
                    <tbody>";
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
                    $supplier_name = $db->shownamefromidAlt($col_nm, $lnkwith, "id=$nm");
                    $supplier_name = ucwords(strtolower($supplier_name));
                } else {
                    $supplier_name = '';
                }


                //$tot_amnt+=$amount=$creditrec['amount'];
                $dbt = number_format((float)$dbt, 2, '.', '');
                $crdt = number_format((float)$crdt, 2, '.', '');
                $sl++;
                $msgg .= "<tr>
                                            <td style='width:20px;'>$sl</td>
                                            <td style='width:330px;'>$supplier_name</td>
                                            <td style='width:140px;'>$subtypenm</td>
                                            <td class='alright' style='width:80px;'><img src='images/rupee.png' height='7' class='rpimg'>$dbt</td>
                                            <td class='alright' style='width:80px;'><img src='images/rupee.png' height='7' class='rpimg'>$crdt</td>
                                        </tr>";
            }
            $tot_dbt = number_format((float)$tot_dbt, 2, '.', '');
            $tot_cdt = number_format((float)$tot_cdt, 2, '.', '');
            $msgg .= "<tr>
                                        <td colspan='3' class='alright'><strong>Total</strong></td>
                                        <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_dbt</strong></td>
                                        <td class='alright'><strong><img src='images/rupee.png' height='7' class='rpimg'>$tot_cdt</strong></td>
                                    </tr>";
        } else {
            $msgg .= "
                            <tr>
                                <td colspan='5' align='center'>
                                    <strong style='color:red;'>! No Record Found</strong>
                                </td>
                            </tr>";
        }
        $msgg .= "
                    </tbody>
                </table>
            </body>
        </html>";
        //echo $msgg;exit();

        if ($cnno == "") $pdfname = "supp_adj_" . $adjid;
        else $pdfname = $cnno;
    }
} else if (isset($_POST['action']) && $_POST['action'] == "vendpmtdtl") {
    $pmtid = $_REQUEST['pmtid'];
    $usrtype = $_REQUEST['usrtype'];
    $trnscto = $db->shownamefromidAlt("trnscto", "fin_payment_entry", "id=$pmtid");
    if ($usrtype == 1) {
        $user_type_name = "Supplier";
        $pdtlqry = $db->getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,b.suplrnm AS userid,b.ponum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn", "fin_payment_entry a INNER JOIN fin_payment_entry_supplier b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_statement_preview d ON a.statement_id=d.id", "a.id=$pmtid", "", "");
    } else if ($usrtype == 2) { //vendor
        $user_type_name = "Vendor";
        if ($trnscto == 'Others') {
            $pdtlqry = $db->getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,b.particlr AS userid,a.preqnum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn", "fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_statement_preview d ON a.statement_id=d.id", "a.id=$pmtid AND b.othrhd=2", "", "");
        } else if ($trnscto == 'Vendor') {
            $pdtlqry = $db->getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,b.vndrnm AS userid,b.ponum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn", "fin_payment_entry a INNER JOIN fin_payment_entry_vendor b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_statement_preview d ON a.statement_id=d.id", "a.id=$pmtid", "", "");
        }
    } else if ($usrtype == 3) { //transporter
        $user_type_name = "Transporter";
        if ($trnscto == 'Others') {
            $pdtlqry = $db->getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,b.particlr AS userid,a.preqnum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn", "fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_statement_preview d ON a.statement_id=d.id", "a.id=$pmtid AND b.othrhd=3", "", "");
        } else if ($trnscto == 'Transporter') {
            $pdtlqry = $db->getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,b.trnsprtrnm AS userid,a.preqnum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn", "fin_payment_entry a INNER JOIN fin_payment_entry_transporter b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_statement_preview d ON a.statement_id=d.id", "a.id=$pmtid", "", "");
        }
    } else if ($usrtype == 4) {
        $user_type_name = "Employee";
        $trnscto = $db->shownamefromidAlt("trnscto", "fin_payment_entry", "id=$pmtid");
        if ($trnscto == 'Others') {
            $pdtlqry = $db->getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,b.particlr AS userid,a.preqnum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn", "fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_statement_preview d ON a.statement_id=d.id", "a.id=$pmtid AND b.othrhd=78", "", "");
        } else if ($trnscto == 'Expense') {
            $pdtlqry = $db->getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,b.expns_for AS userid,a.preqnum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn", "fin_payment_entry a INNER JOIN fin_payment_entry_expense b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_statement_preview d ON a.statement_id=d.id", "a.id=$pmtid", "", "");
        }
    } else if ($usrtype == 6) {
        $user_type_name = "GST";
        /*if($trnscto=='Others'){
            $pdtlqry=$db->getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,b.particlr AS userid,a.preqnum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn","fin_payment_entry a INNER JOIN fin_payment_entry_others b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_statement_preview d ON a.statement_id=d.id","a.id=$pmtid AND b.othrhd=3","","");
        }
        else*/
        if ($trnscto == 'GST') {
            $pdtlqry = $db->getRecordsfromDatabase("a.orgnsn_name,a.pmt_no,a.bankacc_id,b.gstnum AS userid,a.preqnum,d.upload_by,d.upload_dt,c.pr_num,c.account_num,c.transac_type,c.transac_amt,c.transac_dt,c.payee_name,c.reference,c.dscrptn", "fin_payment_entry a INNER JOIN fin_payment_entry_gst b ON a.id=b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id=c.id INNER JOIN fin_statement_preview d ON a.statement_id=d.id", "a.id=$pmtid", "", "");
        }
    }
    //else if($usrtype==4)$user_type_name="Employee";
    else if ($usrtype == 11) $user_type_name = "Customer";

    //$crednoteqry=$db->getRecordsfromDatabase("*","fin_payment_entry","id=$pmtid","","");
    $pdtcnt = $pdtlqry->num_rows;
    if ($pdtcnt > 0) {
        while ($pdtlrec = $pdtlqry->fetch_assoc()) {
            //echo"<pre>";print_r($pdtlrec);echo"</pre>";
            $orgnsn_name = $pdtlrec['orgnsn_name'];
            $bankacc_id = $pdtlrec['bankacc_id'];
            $userid = $pdtlrec['userid'];
            $ponum = $pdtlrec['ponum'];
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

            $accnm = $db->shownamefromidAlt("accnm", "fin_bankaccount", "id=$bankacc_id");
            $organisation = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$orgnsn_name");
            if ($usrtype == 1) $user_name = $db->shownamefromidAlt("supplier_name", "prj_supplier", "id=$userid");
            if ($usrtype == 2) $user_name = $db->shownamefromidAlt("vendor_name", "prj_vendor", "id=$userid");
            if ($usrtype == 3) $user_name = $db->shownamefromidAlt("transport_name", "prj_transport", "id=$userid");
            if ($usrtype == 4) $user_name = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$userid");
            if ($usrtype == 6) $user_name = $userid;
            $fullname = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$upload_by");
        }

        $msgg .= "
        <html>
            <head>
                <style type='text/css'>
                    table, td, th{border: 0.1mm solid #c6bcbc;border-collapse: collapse;padding:8px;font-size:12px;}
                    .alright{text-align: right;}
                    .addrs{width: 340px;word-wrap: break-word;vertical-align: top;}
                    .addrs2{width: 250px;word-wrap: break-word;vertical-align: top;}
                    .addrs3{width: 150px;word-wrap: break-word;vertical-align: top;}
                    .addrs4{width: 100px;word-wrap: break-word;vertical-align: top;}
                    .addrs5{width: 500px;word-wrap: break-word;vertical-align: top;}
                    .rpimg{padding-top:2px;}
                </style>
            </head>
            <body style='font-family:Helvetica, Arial, sans-serif !important;'>";
        $msgg .= "
                <table align='center' style='width:680px;border:1px solid #333; background-color:#EFEFEF; font-family:Helvetica, Arial, sans-serif;'>
                    <thead>
                        <tr><td colspan='2' align='center'><strong>Payment Details</strong></td></tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class='addrs'>
                                <strong>Reference No : </strong>$reference<br>
                                <strong>PO No : </strong>$ponum<br>
                                <strong>PR No : </strong>$pr_num<br>
                                <strong>Transaction Type : </strong>$transac_type<br>
                                <strong>Transaction Amount : </strong>$transac_amt<br>
                                <strong>Transaction Date : </strong>$transac_dt<br>
                                <strong>Description : </strong>$dscrptn<br>                        
                            </td>
                            <td class='addrs'>
                                <strong>Organisation : </strong>$organisation<br>
                                <strong>$user_type_name";
        if ($usrtype != 6) {
            $msgg .= " Name";
        }
        $msgg .= " : </strong>$user_name<br>
                                <strong>Payee Name : </strong>$payee_name<br>
                                <strong>Bank Name : </strong>$accnm<br>                        
                                <strong>Account No : </strong>$account_num<br>
                                <strong>Statement Uploaded On : </strong>$upload_dt<br>
                                <strong>Statement Uploaded By : </strong>$fullname<br>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </body>
        </html>";
        //echo $msgg;exit();

        $pdfname = $user_type_name . "_pmt_" . $pmtid;
    }
} else if (isset($_POST['action']) && $_POST['action'] == "gstlist4ledgr") {
    //echo'<pre>';print_r($_POST);echo"</pre>";exit();
    include_once("../project/panel/mpdf/mpdf.php");
    $en_en_ledgdtls = $_POST['en_en_ledgdtls'];
    $en_ledgdtls = base64_decode($en_en_ledgdtls);
    $ledgdtls = json_decode($en_ledgdtls, true);
    //echo'<pre>';print_r($ledgdtls);echo"</pre>";
    $filter_ledg_array = $ledgdtls['filter_ledg_array'];
    $credcnt = count($filter_ledg_array);

    $orgnname = $_POST['orgnname'];
    $orggst = $_POST['orggst'];
    $userstatename = $_POST['userstatename'];

    //===========mpdf start=================
    $mpdf = $mpdf = new mPDF(
        'c',    // mode - default ''
        '',    // format - A4, for example, default ''
        0,     // font size - default 0
        'Arial',    // default font family
        5,    // margin_left
        5,    // margin right
        5,    // margin top
        5,    // margin bottom
        5,     // margin header
        5,     // margin footer
        'P'
    );  // L - landscape, P - portrait

    // Define the Header/Footer before writing anything so they appear on the first page

    // Set a simple Footer including the page number
    $mpdf->setFooter('{PAGENO}');

    ob_start();
?>
    <style type="text/css">
        table {
            border-collapse: collapse;
            font-size: 12px;
        }

        table,
        td,
        th {
            border: 1px solid lightgrey;
        }

        table>tbody>tr>td {
            padding-top: 15px !important;
            padding-bottom: 15px !important;
        }
    </style>

    <div id="page_print">
        <div id="print_header"></div>
        <div id="print_body">

            <div class="full_page">
                <table width="100%">
                    <thead>
                        <tr>
                            <td colspan="2" style="padding:8px 0px 8px 0px;">
                                <strong>GST Finance Report</strong>
                            </td>
                            <td colspan="2">
                                <strong>Organisation : </strong><?= $orgnname ?>
                            </td>
                        </tr>
                        <tr style="background-color: #f7f5f5;">
                            <th style="text-align:center;padding:8px 0px 8px 0px;" width="4%">S/N</th>
                            <th width="32%">State</th>
                            <th width="32%">GST No.</th>
                            <th style="text-align: right;" width="32%">Balance</th>
                        </tr>
                    </thead>
                    <tbody>

                        <?php if ($credcnt > 0) {
                            $sl = 0;
                            $all_cumm = 0;
                            foreach ($filter_ledg_array as $orggst => $invlist) {
                                $totcumm = 0;
                                foreach ($invlist as $invrec) {
                                    $orgsid = $invrec['orgsid'];
                                    $totcumm = $invrec['cumm'];
                                }
                                $all_cumm += $totcumm;
                                $en_invlist = json_encode($invlist);
                                $en_en_invlist = base64_encode($en_invlist);
                                if (isset($orgsid) && $orgsid > 0) $userstatename = $db->shownamefromidAlt("sname", "prj_state", "id=$orgsid");
                                else $userstatename = '';
                                $totcumm = number_format((float)$totcumm, 2, '.', '');
                                $sl++;
                        ?>
                                <tr>
                                    <td align="center" style="padding:8px 0px 8px 0px;"><?= $sl ?></td>
                                    <td><?= $userstatename ?></td>
                                    <td><?= $orggst ?></td>
                                    <td align="right"><img src="images/rupee.png" height="7" class="rpimg"><?= $totcumm ?></td>
                                </tr>
                        <?php
                            }
                        }
                        $all_cumm = number_format((float)$all_cumm, 2, '.', '');
                        ?>
                        <tr>
                            <td colspan="3" align="right" style="padding:8px 0px 8px 0px;"><strong>TOTAL</strong></td>
                            <td align="right"><img src="images/rupee.png" height="7" class="rpimg"><strong><?= $all_cumm ?></strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php
    //$pdfname="gst_invlist".time();
    $html = ob_get_contents();
    ob_end_clean();
    //echo $html;
    // send the captured HTML from the output buffer to the mPDF class for processing.
    $mpdf->WriteHTML($html);
    // D is for download, I is for browser output, F is for local save, S is to return as string.
    $mpdf->Output('gst_report_' . time() . '.pdf', 'D');
    exit();
} else if (isset($_POST['action']) && $_POST['action'] == "gstmonthwiserpt") {
    $en_en_mothwise_gst_ledger = $_POST['encen_mothwise_gst_ledger'];
    $en_mothwise_gst_ledger = base64_decode($en_en_mothwise_gst_ledger);
    $mothwise_gst_ledger = json_decode($en_mothwise_gst_ledger, true);
    $orgnname = $_POST['orgnname'];
    $orggst = $_POST['orggst'];
    $userstatename = $_POST['userstatename'];
    $fcyear = $_POST['fcyear'];

    $msgg = '';
    $msgg .= "
    <html>
        <head>
            <style type='text/css'>
                table, td, th{border: 0.1mm solid #c6bcbc;border-collapse: collapse;padding:5px;font-size:10px;}
                .alright{text-align: right;}
                .addrs{width: 140px;word-wrap: break-word;vertical-align: top;}
                .addrs1{width: 20px;word-wrap: break-word;vertical-align: top;}
                .addrs2{width: 100px;word-wrap: break-word;vertical-align: top;}
                .addrs3{width: 350px;word-wrap: break-word;vertical-align: top;}
                .addrs4{width: 300px;word-wrap: break-word;vertical-align: top;}
                .addrs5{width: 670px;word-wrap: break-word;vertical-align: top;}
                .rpimg{padding-top:2px;}
            </style>
        </head>
        <body style='font-family:Helvetica, Arial, sans-serif !important;'>";
    $msgg .= '<table align="center" style="width:610px;border:1px solid #333; background-color:#EFEFEF; font-family:Helvetica, Arial, sans-serif;">
                <thead>
                    <tr>
                        <td colspan="2" align="center">
                            <strong>Period : </strong>' . $fcyear . '
                        </td>
                        <td colspan="2" align="center">
                            <strong>Organisation : </strong>' . $orgnname . '
                        </td>
                        <td colspan="1" align="center">
                            <strong>State : </strong>' . $userstatename . '
                        </td>
                        <td colspan="2" align="center">
                            <strong>GST No : </strong>' . $orggst . '
                        </td>
                    </tr>
                    <tr class="info">
                        <th class="addrs1">S/N</th>
                        <th>Month</th>
                        <th class="addrs2" style="text-align: right;">Opening Balance</th>
                        <th class="addrs2" style="text-align: right;">Input GST</th>
                        <th class="addrs2" style="text-align: right;">Output GST</th>
                        <th class="addrs2" style="text-align: right;">Payments</th>
                        <th class="addrs2" style="text-align: right;">Cummulative</th>
                    </tr>
                </thead>
                <tbody>';

    $sl = 0;

    $all_ipgst = 0;
    $all_opgst = 0;
    $all_cumm = 0;
    $cumm = '0.00';
    foreach ($mothwise_gst_ledger as $datekey => $finv) {

        if ($finv != '') {
            $tot_ipgst = 0;
            $tot_opgst = 0;
            $tot_pmt = 0;
            foreach ($finv as $key => $custrec) {
                if ($custrec['type'] == 6) {
                    $tot_pmt += $custrec['ipgst'];
                } else if ($custrec['type'] == 11) {
                    $tot_opgst += $custrec['opgst'];
                } else {
                    $tot_ipgst += $custrec['ipgst'];
                }
            }
            $all_ipgst += $tot_ipgst;
            $all_opgst += $tot_opgst;
            $all_pmt += $tot_pmt;
            $cnt = count($finv);
            $cumm = $finv[$cnt - 1]['cumm'];
            $all_cumm += $cumm;
        } else {
            $tot_ipgst = '';
            $tot_opgst = '';
            $tot_pmt = '';
            //$cumm='';
        }

        if ($sl == 0) {
            $obbb = $cumm + $tot_opgst - $tot_ipgst - $tot_pmt;
        }

        if ($tot_ipgst != '') $tot_ipgst = number_format((float)$tot_ipgst, 2, '.', '');
        if ($tot_opgst != '') $tot_opgst = number_format((float)$tot_opgst, 2, '.', '');
        if ($tot_pmt != '') $tot_pmt = number_format((float)$tot_pmt, 2, '.', '');
        if ($cumm != '') $cumm = number_format((float)$cumm, 2, '.', '');
        $sl++;
        $msgg .= '<tr>
                                <td class="addrs1">' . $sl . '</td>
                                <td>' . $datekey . '</td>
                                <td class="addrs2" align="right">';
        if ($sl == 1) $msgg .= '<img src="images/rupee.png" height="7" class="rpimg">' . $obbb;
        $msgg .= '</td>
                                <td align="right">';
        if ($tot_ipgst != '') $msgg .= '<img src="images/rupee.png" height="7" class="rpimg">' . $tot_ipgst;
        else $msgg .= '0.00';
        $msgg .= '</td>
                                <td class="addrs2" align="right">' . $tot_opgst . '</td>
                                <td align="right">';
        if ($tot_pmt != '') $msgg .= '<img src="images/rupee.png" height="7" class="rpimg">' . $tot_pmt;
        else $msgg .= '0.00';
        $msgg .= '</td>
                                <td align="right">';
        if ($cumm != '') $msgg .= '<img src="images/rupee.png" height="7" class="rpimg">' . $cumm;
        else $msgg .= '0.00';
        $msgg .= '</td>
                            </tr>';
    }

    $msgg .= '</tbody>
            </table>
        </body>
    </html>';

    $pdfname = "gst_mntwise" . time();
} else if (isset($_POST['action']) && $_POST['action'] == "gstinvlst") {
    //print_r($_POST);exit();
    include_once("../project/panel/mpdf/mpdf.php");
    $en_je_finv = $_POST['en_je_finv'];
    $fcyear = $_POST['fcyear'];
    $orgnname = $_POST['orgnname'];
    $orggst = $_POST['orggst'];
    $userstatename = $_POST['userstatename'];
    if ($userstatename == "") $userstatename = $_POST['userstname'];
    $en_ledgdtls = base64_decode($en_je_finv);
    $mothwise_gst_ledger = json_decode($en_ledgdtls, true);

    //===========mpdf start=================
    $mpdf = $mpdf = new mPDF(
        'c',    // mode - default ''
        '',    // format - A4, for example, default ''
        0,     // font size - default 0
        'Arial',    // default font family
        5,    // margin_left
        5,    // margin right
        5,    // margin top
        5,    // margin bottom
        5,     // margin header
        5,     // margin footer
        'P'
    );  // L - landscape, P - portrait

    // Define the Header/Footer before writing anything so they appear on the first page

    // Set a simple Footer including the page number
    $mpdf->setFooter('{PAGENO}');

    ob_start();
?>
    <style type="text/css">
        table {
            border-collapse: collapse;
            font-size: 10px;
        }

        table,
        td,
        th {
            border: 1px solid lightgrey;
        }

        table>tbody>tr>td {
            padding-top: 10px !important;
            padding-bottom: 10px !important;
        }
    </style>
    <div id="page_print">
        <div id="print_header">
        </div>
        <div id="print_body">

            <div class="full_page">
                <table width="100%">
                    <thead>
                        <tr style="background-color: #f7f5f5;">
                            <td colspan="2" align="center" style="padding:8px 0px 8px 0px;">
                                <strong>Period : </strong><?= $fcyear ?>
                            </td>
                            <td colspan="3" align="center">
                                <strong>Organisation : </strong><?= $orgnname ?>
                            </td>
                            <td colspan="4" align="center">
                                <strong>State : </strong><?= $userstatename ?>
                            </td>
                            <td colspan="3" align="center">
                                <strong>GST No : </strong><?= $orggst ?>
                            </td>
                        </tr>
                        <tr style="background-color: #f7f5f5;">
                            <td colspan="2" style="padding:8px 0px 8px 0px;">
                                <strong>Input GST</strong>
                            </td>
                            <td colspan="10" align="center">
                            </td>
                        </tr>
                        <tr style="background-color: #f7f5f5;">
                            <th style="padding:8px 0px 8px 0px;">S/N</th>
                            <th>Party/ Dept</th>
                            <th>Type</th>
                            <th>State</th>
                            <th>GST</th>
                            <th>Invoice No.</th>
                            <th style="text-align: right;">Invoice Value</th>
                            <th style="text-align: right;">Basic Value</th>
                            <th style="text-align: right;">CGST</th>
                            <th style="text-align: right;">SGST</th>
                            <th style="text-align: right;">IGST</th>
                            <th style="text-align: right;">Total GST</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sl = 0;

                        $all_invamnt = 0;
                        $all_taxableamnt = 0;
                        $all_totcgst = 0;
                        $all_totsgst = 0;
                        $all_totigst = 0;
                        $all_totgst = 0;
                        foreach ($mothwise_gst_ledger as $key => $dtls) {
                            $type = $dtls['type'];
                            if ($type == 1 || $type == 2 || $type == 3 || $type == 5) {
                                $id = $dtls['id'];
                                $username = $dtls['username'];
                                $username = ucwords(strtolower($username));
                                $bilstate = $dtls['bilstate'];
                                $billstatename = $db->shownamefromidAlt("sname", "prj_state", "id=$bilstate");
                                $gstno = $dtls['gstno'];
                                $invoice_no = $dtls['invoice_no'];
                                $all_totgst += $ipgst = $dtls['ipgst'];
                                $all_invamnt += $invamnt = $dtls['invamnt'];
                                $createddate = $dtls['createddate'];
                                $invtype = $dtls['invtype'];
                                $all_taxableamnt += $taxableamnt = $dtls['taxableamnt'];
                                $all_totcgst += $totcgst = $dtls['totcgst'];
                                $all_totsgst += $totsgst = $dtls['totsgst'];
                                $all_totigst += $totigst = $dtls['totigst'];
                                //$all_totgst+=$totgst=$dtls['totgst'];

                                $ipgst = number_format((float)$ipgst, 2, '.', '');
                                $taxableamnt = number_format((float)$taxableamnt, 2, '.', '');
                                $totcgst = number_format((float)$totcgst, 2, '.', '');
                                $totsgst = number_format((float)$totsgst, 2, '.', '');
                                $totigst = number_format((float)$totigst, 2, '.', '');
                                $totgst = number_format((float)$totgst, 2, '.', '');

                                $sl++;
                        ?>
                                <tr>
                                    <td style="padding:8px 0px 8px 0px;"><?= $sl ?></td>
                                    <td><?= $username ?></td>
                                    <td><?= $invtype ?></td>
                                    <td><?= $billstatename ?></td>
                                    <td><?= $gstno ?></td>
                                    <td><?= $invoice_no ?></td>
                                    <td align="right"><img src="images/rupee.png" height="7" class="rpimg"><?= $invamnt ?></td>
                                    <td align="right"><img src="images/rupee.png" height="7" class="rpimg"><?= $taxableamnt ?></td>
                                    <td align="right"><?= $totcgst ?></td>
                                    <td align="right"><?= $totsgst ?></td>
                                    <td align="right"><?= $totigst ?></td>
                                    <td align="right"><img src="images/rupee.png" height="7" class="rpimg"><?= $ipgst ?></td>
                                </tr>
                            <?php }
                        }
                        if ($sl > 0) {
                            $all_invamnt = number_format((float)$all_invamnt, 2, '.', '');
                            $all_taxableamnt = number_format((float)$all_taxableamnt, 2, '.', '');
                            $all_totcgst = number_format((float)$all_totcgst, 2, '.', '');
                            $all_totsgst = number_format((float)$all_totsgst, 2, '.', '');
                            $all_totigst = number_format((float)$all_totigst, 2, '.', '');
                            $all_totgst = number_format((float)$all_totgst, 2, '.', '');

                            ?>
                            <tr>
                                <td colspan="6" align="right" style="padding:8px 0px 8px 0px;"><strong>TOTAL</strong></td>
                                <td align="right"><img src="images/rupee.png" height="7" class="rpimg"><strong><?= $all_invamnt ?></strong></td>
                                <td align="right"><img src="images/rupee.png" height="7" class="rpimg"><strong><?= $all_taxableamnt ?></strong></td>
                                <td align="right"><img src="images/rupee.png" height="7" class="rpimg"><strong><?= $all_totcgst ?></strong></td>
                                <td align="right"><img src="images/rupee.png" height="7" class="rpimg"><strong><?= $all_totsgst ?></strong></td>
                                <td align="right"><img src="images/rupee.png" height="7" class="rpimg"><strong><?= $all_totigst ?></strong></td>
                                <td align="right"><img src="images/rupee.png" height="7" class="rpimg"><strong><?= $all_totgst ?></strong></td>
                            </tr>
                        <?php } else { ?>
                            <tr>
                                <td colspan="12" align="center" style="color: red;padding:8px 0px 8px 0px;">! Record Not Found</td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>

                <table width="100%">
                    <thead>
                        <tr style="background-color: #f7f5f5;">
                            <td colspan="2" style="padding:8px 0px 8px 0px;">
                                <strong>Output GST</strong>
                            </td>
                            <td colspan="10" align="center"></td>
                        </tr>
                        <tr style="background-color: #f7f5f5;">
                            <th style="padding:8px 0px 8px 0px;">S/N</th>
                            <th>Party/ Dept</th>
                            <th>Type</th>
                            <th>State</th>
                            <th>GST</th>
                            <th>Invoice No.</th>
                            <th style="text-align: right;">Invoice Value</th>
                            <th style="text-align: right;">Basic Value</th>
                            <th style="text-align: right;">CGST</th>
                            <th style="text-align: right;">SGST</th>
                            <th style="text-align: right;">IGST</th>
                            <th style="text-align: right;">Total GST</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sl2 = 0;

                        $all_invamnt = 0;
                        $all_taxableamnt = 0;
                        $all_totcgst = 0;
                        $all_totsgst = 0;
                        $all_totigst = 0;
                        $all_totgst = 0;
                        foreach ($mothwise_gst_ledger as $key => $dtls) {
                            $type = $dtls['type'];
                            if ($type == 11) {
                                $id = $dtls['id'];
                                $invoice_no = $dtls['invoice_no'];
                                $username = $dtls['username'];
                                $username = ucwords(strtolower($username));
                                $bilstate = $dtls['bilstate'];
                                $billstatename = $db->shownamefromidAlt("sname", "prj_state", "id=$bilstate");
                                $gstno = $dtls['gstno'];
                                $all_invamnt += $invamnt = $dtls['invamnt'];
                                $createddate = $dtls['createddate'];
                                $invtype = $dtls['invtype'];
                                $all_taxableamnt += $taxableamnt = $dtls['taxableamnt'];
                                $all_totcgst += $totcgst = $dtls['totcgst'];
                                $all_totsgst += $totsgst = $dtls['totsgst'];
                                $all_totigst += $totigst = $dtls['totigst'];
                                $all_totgst += $totgst = $dtls['totgst'];

                                $invamnt = number_format((float)$invamnt, 2, '.', '');
                                $taxableamnt = number_format((float)$taxableamnt, 2, '.', '');
                                $totcgst = number_format((float)$totcgst, 2, '.', '');
                                $totsgst = number_format((float)$totsgst, 2, '.', '');
                                $totigst = number_format((float)$totigst, 2, '.', '');
                                $totgst = number_format((float)$totgst, 2, '.', '');

                                $sl2++;
                        ?>
                                <tr>
                                    <td style="padding:8px 0px 8px 0px;"><?= $sl2 ?></td>
                                    <td><?= $username ?></td>
                                    <td><?= $invtype ?></td>
                                    <td><?= $billstatename ?></td>
                                    <td><?= $gstno ?></td>
                                    <td><?= $invoice_no ?></td>
                                    <td align="right"><img src="images/rupee.png" height="7" class="rpimg"><?= $invamnt ?></td>
                                    <td align="right"><img src="images/rupee.png" height="7" class="rpimg"><?= $taxableamnt ?></td>
                                    <td align="right"><img src="images/rupee.png" height="7" class="rpimg"><?= $totcgst ?></td>
                                    <td align="right"><img src="images/rupee.png" height="7" class="rpimg"><?= $totsgst ?></td>
                                    <td align="right"><img src="images/rupee.png" height="7" class="rpimg"><?= $totigst ?></td>
                                    <td align="right"><img src="images/rupee.png" height="7" class="rpimg"><?= $totgst ?></td>
                                </tr>
                            <?php }
                        }
                        if ($sl2 > 0) {
                            $all_invamnt = number_format((float)$all_invamnt, 2, '.', '');
                            $all_taxableamnt = number_format((float)$all_taxableamnt, 2, '.', '');
                            $all_totcgst = number_format((float)$all_totcgst, 2, '.', '');
                            $all_totsgst = number_format((float)$all_totsgst, 2, '.', '');
                            $all_totigst = number_format((float)$all_totigst, 2, '.', '');
                            $all_totgst = number_format((float)$all_totgst, 2, '.', '');
                            ?>
                            <tr>
                                <td colspan="6" align="right" style="padding:8px 0px 8px 0px;"><strong>TOTAL</strong></td>
                                <td align="right"><img src="images/rupee.png" height="7" class="rpimg"><strong><?= $all_invamnt ?></strong></td>
                                <td align="right"><img src="images/rupee.png" height="7" class="rpimg"><strong><?= $all_taxableamnt ?></strong></td>
                                <td align="right"><img src="images/rupee.png" height="7" class="rpimg"><strong><?= $all_totcgst ?></strong></td>
                                <td align="right"><img src="images/rupee.png" height="7" class="rpimg"><strong><?= $all_totsgst ?></strong></td>
                                <td align="right"><img src="images/rupee.png" height="7" class="rpimg"><strong><?= $all_totigst ?></strong></td>
                                <td align="right"><img src="images/rupee.png" height="7" class="rpimg"><strong><?= $all_totgst ?></strong></td>
                            </tr>
                        <?php } else { ?>
                            <tr>
                                <td colspan="12" align="center" style="color: red;padding:8px 0px 8px 0px;">! Record Not Found</td>
                            </tr>
                        <?php } ?>

                    </tbody>
                </table>


                <table width="100%">
                    <thead>
                        <tr style="background-color: #f7f5f5;">
                            <td colspan="2" style="padding:8px 0px 8px 0px;">
                                <strong>Payments</strong>
                            </td>
                            <td colspan="4" align="center"></td>
                        </tr>
                        <tr style="background-color: #f7f5f5;">
                            <th style="padding:8px 0px 8px 0px;">S/N</th>
                            <th>Type</th>
                            <th>Reference</th>
                            <th>Particulars</th>
                            <th>Payment Date</th>
                            <th style="text-align: right;">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php

                        $sl2 = 0;

                        $all_invamnt = 0;
                        $all_taxableamnt = 0;
                        $all_totcgst = 0;
                        $all_totsgst = 0;
                        $all_totigst = 0;
                        $all_totgst = 0;
                        foreach ($mothwise_gst_ledger as $key => $dtls) {
                            $type = $dtls['type'];
                            if ($type == 6) {
                                $id = $dtls['id'];
                                $invoice_no = $dtls['invoice_no'];
                                $username = $dtls['username'];
                                $username = ucwords(strtolower($username));
                                $bilstate = $dtls['bilstate'];
                                $billstatename = $db->shownamefromidAlt("sname", "prj_state", "id=$bilstate");
                                $gstno = $dtls['gstno'];
                                $all_invamnt += $invamnt = $dtls['invamnt'];
                                $createddate = $dtls['createddate'];
                                $invtype = $dtls['invtype'];
                                $all_taxableamnt += $taxableamnt = $dtls['taxableamnt'];
                                $all_totgst += $totgst = $dtls['totgst'];

                                $invamnt = number_format((float)$invamnt, 2, '.', '');
                                $taxableamnt = number_format((float)$taxableamnt, 2, '.', '');
                                $totgst = number_format((float)$totgst, 2, '.', '');

                                $sl2++;
                        ?>
                                <tr>
                                    <td style="padding:8px 0px 8px 0px;"><?php echo $sl2; ?></td>
                                    <td><?php echo $invtype; ?></td>
                                    <td><?php echo $invoice_no; ?></td>
                                    <td><?php echo $username; ?></td>
                                    <td><?php echo $createddate; ?></td>
                                    <td align="right"><img src="images/rupee.png" height="7" class="rpimg"><?php echo $invamnt; ?></td>
                                </tr>
                            <?php }
                        }
                        if ($sl2 > 0) {
                            $all_invamnt = number_format((float)$all_invamnt, 2, '.', '');
                            $all_taxableamnt = number_format((float)$all_taxableamnt, 2, '.', '');
                            $all_totgst = number_format((float)$all_totgst, 2, '.', '');
                            ?>
                            <tr>
                                <td colspan="5" align="right" style="padding:8px 0px 8px 0px;"><strong>TOTAL</strong></td>
                                <td align="right"><img src="images/rupee.png" height="7" class="rpimg"><strong><?php echo $all_totgst; ?></strong></td>
                            </tr>';
                        <?php } else { ?>
                            <tr>
                                <td colspan="6" align="center" style="color: red;padding:8px 0px 8px 0px;">! Record Not Found</td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php
    //$pdfname="gst_invlist".time();
    $html = ob_get_contents();
    ob_end_clean();
    //echo $html;
    // send the captured HTML from the output buffer to the mPDF class for processing.
    $mpdf->WriteHTML($html);
    // D is for download, I is for browser output, F is for local save, S is to return as string.
    $mpdf->Output('gst_invlist_' . time() . '.pdf', 'D');
    exit();
}

if (isset($msgg) && isset($pdfname)) {
    try {

        //$html2pdf = new HTML2PDF('P', 'A4', 'en', true, 'UTF-8', array(5, 10, 0, 0));
        $html2pdf = new HTML2PDF('P', 'A4', 'en', true, 'UTF-8', array(5, 5, 5, 5));
        $html2pdf->setDefaultFont("dejavuserif");
        $html2pdf->setTestTdInOnePage(false);
        $html2pdf->pdf->SetDisplayMode('real', 'continuous');
        //$html2pdf->pdf->SetDisplayMode('fullpage');
        $html2pdf->writeHTML($msgg);
        $pdffilename = "$pdfname.pdf";
        ob_end_clean();
        //$pdffilepath="./".$pdffilename;
        //$html2pdf->Output($pdffilepath,'F');//Save in Local Server
        $html2pdf->Output($pdffilename, 'D'); //Download Without Saving.

    } catch (HTML2PDF_exception $e) {
        echo $e;
        exit;
    }
} ?>