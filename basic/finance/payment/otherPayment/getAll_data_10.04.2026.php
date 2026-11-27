<?php
include("../../../config.php");
require_once('../../../auth.php');
include "../../dbFunctions.php";
include('../../../approvalmatrixfunction.php');

$db = new Dbfunctions($con);
setlocale(LC_NUMERIC, 'en_IN');

$sessionid = $_SESSION['ERP_SESS_ID'];
$action = $_REQUEST['action'];
$usrtype = $_REQUEST['usrtype'];
$p_no = $_POST['p_no'];

function breakLineWithSpace($text)
{
    $textWithSpaces = str_replace('#', ' ', $text);
    return nl2br($textWithSpaces); // Using nl2br to preserve new lines in HTML
}
function breakLineWithSpaceByCount($text, $count)
{
    $textWithSpaces = chunk_split($text, $count, ' ');
    return nl2br(trim($textWithSpaces)); // Trim to avoid trailing spaces/newlines
}

function formatIndianCurrencySP($amount, $style)
{
    $amount = number_format($amount, 2, '.', '');

    // Split into the whole number and decimal parts
    $parts = explode('.', $amount);
    $wholeNumber = $parts[0];
    $decimalPart = isset($parts[1]) ? '.' . $parts[1] : '';

    // Format the digits according to Indian grouping system
    $lastThreeDigits = substr($wholeNumber, -3);
    $remainingDigits = substr($wholeNumber, 0, -3);
    if ($remainingDigits != '') {
        $remainingDigits = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $remainingDigits);
        $formattedAmount = $remainingDigits . ',' . $lastThreeDigits;
    } else {
        $formattedAmount = $lastThreeDigits;
    }
    if ($style == '1') {
        return '₹ ' . $formattedAmount . $decimalPart;
    } else {
        return 'NA';
    }
}


//-- Total Inprocess Amount pending for approve Extra details
if ($action == "DetailsViewofThis") {
    if (isset($_POST['pageType']) && $_POST['pageType'] != '') {
        $editpageId = mysqli_real_escape_string($con, $_POST['pageType']);
        $extraCondition  = "  AND x.pay_request_id !='$editpageId'  ";
    } else {
        $extraCondition = '';
    }

    if (isset($_POST['revmapEditId']) && $_POST['revmapEditId'] != '') { // this is only used for the Reversemapping while edit 
        $editpageId = mysqli_real_escape_string($con, $_POST['revmapEditId']);
        $extraConditionRevmap  = " AND x.id !='$editpageId' ";
    } else {
        $extraConditionRevmap = '';
    }

    $subAction = isset($_POST['subAction']) ? $_POST['subAction'] : null;
    $suplirid = isset($_POST['suplir_id']) ? $_POST['suplir_id'] : null;
    $prjnm = isset($_POST['p_no']) ? $_POST['p_no'] : null;
    $subPrj = isset($_POST['sp_no']) ? $_POST['sp_no'] : null;

    $dateFormat = $db->shownamefromidAlt("value", "site_setting_tbl", "code='df'");
    $supplier_name = $db->shownamefromidAlt("supplier_name", "prj_supplier", "id='$suplirid'");
    $supplier_address = $db->shownamefromidAlt("supplier_address", "prj_supplier", "id='$suplirid'");
    $sup_tin_no = $db->shownamefromidAlt("sup_tin_no", "prj_supplier", "id='$suplirid'"); ?>
    <div class="panel panel-info m-1">
        <div class="panel-heading p-1">
            <div class="row">
                <div class="col-md-10 m-0">
                    <?php
                    echo "Supplier Wise In-Process Amount Details";
                    ?>
                </div>
            </div>
        </div>
        <style>
            /* Ensure table has a defined height for scrolling */
            #example2 {
                max-height: 400px;
                overflow-y: auto;
            }

            /* Sticky header for #example2 */
            #example2 thead th {
                position: sticky;
                top: 0;
                background-color: #f8f9fa;
                color: #000;
                z-index: 1;
                border-bottom: 2px solid #ddd;
                padding: 8px;
            }

            /* Apply styles only to #example2 */
            #example2 tr td,
            #example2 tr th {
                vertical-align: middle;
            }

            #example2::-webkit-scrollbar {
                width: 8px;
            }

            #example2::-webkit-scrollbar-thumb {
                background: #89a8a8;
                border-radius: 5px;
            }

            #example2::-webkit-scrollbar-track {
                background: #dadada;
            }

            #example2 tr th {
                background-color: #dad9d1;
            }

            hr {
                border-top: 2px dashed darkgreen !important;
            }
        </style>
        <script>
            $(document).ready(function() {
                function breakLineWithSpace(text) {
                    length = 20;
                    let result = [];
                    for (let i = 0; i < text.length; i += length) {
                        result.push(text.substring(i, i + length));
                    }
                    return result.join('<br>'); // Using <br> to create line breaks in HTML
                }
            })
        </script>
        <!--
        PR0243-S  == Payment Request Pending (Supplier)
        PA01-S  ==   Payment Assignment Pending (Supplier)
        PBNK-S  == Banking Import Pending (Supplier)
        JEPR03-S  == Jounranal Expense Request Pending (Jounrla Expense)
        ADI03-S  ==  Adjustment  Request Pending (Adjustment)
        DDP-S  == Direct Debit payment Pending (PO with Ledger)
        PR0243-SP  == Payment Request Pending (Sub-project)
        PA01-SP  == Payment Assignment Pending (Sub-Project)
        PBNK-SP  == Banking Import Pending (Sub-project)
          -->
        <div class="panel-body p-0" id="showledgerstmtdiv" style="max-height: 550px; overflow-y: auto;">
            <?php if ($subAction == 'PR0243-SP') {
                // Array to hold all results
                $combinedResults = [];

                // Define an array of queries and their respective source names
                $queries = [
                    "Vendor" => "SELECT x.payreq_id AS pmtRqId,z.request_for,z.pr_num AS ReqNumber, x.prjnm,y.subprjid, z.payreq_dt AS EntryDate, z.payreq_amt AS ReqAmount, z.payreq_status,z.payreq_by_id, m.fullname,vj.vendor_name AS pymmentTo FROM `fin_payment_request_vendor_subprj` y INNER JOIN fin_payment_request_vendor x ON x.id = y.vndr_req_id INNER JOIN fin_all_pay_request z ON x.payreq_id = z.pay_request_id LEFT JOIN mstr_emp m ON (m.id = z.payreq_by_id) LEFT JOIN prj_vendor vj ON (vj.id = x.vendornm) WHERE  x.prjnm = '$prjnm' AND z.payreq_status NOT IN ('1','6')  ", //y.subprjid='$subPrj' AND

                    "Other" => "SELECT y.payreq_id AS pmtRqId, x.request_for,x.pr_num AS ReqNumber, y.prjid, y.subprj_id, y.prtclr,y.othrhead, x.payreq_dt AS EntryDate, x.payreq_amt AS ReqAmount, x.payreq_status, x.payreq_by_id, m.fullname FROM `fin_all_pay_request` x INNER JOIN `fin_payment_request_others` y ON y.payreq_id = x.pay_request_id LEFT JOIN mstr_emp m ON (m.id = x.payreq_by_id) WHERE x.request_for LIKE 'Others'  AND y.prjid='$prjnm' AND x.payreq_status NOT IN ('1','6') $extraCondition", //AND y.subprj_id = '$subPrj'

                    "Transporter" => "SELECT a.pay_request_id AS pmtRqId,a.request_for,a.pr_num AS ReqNumber, b.prjid, b.subprj_id,a.payreq_dt AS EntryDate,a.payreq_amt AS ReqAmount,a.payreq_status,a.payreq_by_id, m.fullname,tj.transport_name AS pymmentTo FROM fin_all_pay_request a INNER JOIN fin_payment_request_transporter b ON b.payreq_id = a.pay_request_id LEFT JOIN mstr_emp m ON (m.id = a.payreq_by_id) LEFT JOIN prj_transport tj ON (tj.id = b.trnsprtnm) WHERE a.payreq_status NOT IN ('1','6') AND b.prjid = '$prjnm' ", //AND b.subprj_id = '$subPrj'

                    "Supplier" => "SELECT b.payreq_id AS pmtRqId, c.request_for,c.pr_num AS ReqNumber,b.prjctnm, b.sprjctnm,c.payreq_dt AS EntryDate, c.payreq_amt AS ReqAmount, c.payreq_amt AS totReqAmnt, c.payreq_status,c.payreq_by_id, m.fullname,sj.supplier_name AS pymmentTo FROM  fin_all_pay_request c INNER JOIN fin_payment_request_supplier b ON b.payreq_id = c.pay_request_id LEFT JOIN mstr_emp m ON (m.id = c.payreq_by_id) LEFT JOIN prj_supplier sj ON (sj.id = b.splrnm) WHERE c.payreq_status NOT IN ('1','6') AND b.prjctnm = '$prjnm' ", //AND b.sprjctnm = '$subPrj'

                    "Rent" => "SELECT b.payreq_id AS pmtRqId,b.client, c.request_for,c.pr_num AS ReqNumber,b.p_id, b.sp_id,c.payreq_dt AS EntryDate,b.rate AS ReqAmount,c.payreq_status,c.payreq_by_id, m.fullname FROM fin_payment_request_rent a INNER JOIN fin_payment_request_rent_details b ON a.id = b.last_rnt_req_id AND a.payreq_id = b.payreq_id INNER JOIN fin_all_pay_request c ON a.payreq_id = c.pay_request_id LEFT JOIN mstr_emp m ON (m.id = c.payreq_by_id) WHERE c.payreq_status NOT IN ('1','6') AND b.p_id='$prjnm' ", //AND b.sp_id= '$subPrj'

                    "Expense" => "SELECT 'Expense' AS request_for, a.id AS pmtRqId, a.req_no AS ReqNumber, a.req_for AS pymmentTo, a.project_id, a.sub_project_id, a.is_approve_show, a.total_amount AS ReqAmount,a.req_by AS payreq_by_id,a.created_on AS EntryDate, m.fullname FROM exp_payment_request a LEFT JOIN mstr_emp m ON (m.id = a.req_by) WHERE a.is_approve_show NOT IN ('1','6') AND a.project_id='$prjnm' ", //AND a.sub_project_id= '$subPrj'

                    "Cheque" => "SELECT 'Cheque Assign Entry' AS request_for, x.id as pmtRqId, y.no_ofchq AS ReqNumber, x.amount as ReqAmount, x.created_by AS payreq_by_id, x.created_on  AS EntryDate,  m.fullname,z.propstyp,z.prpsnm,z.prpsother, n.supplier_name AS pymmentTo  FROM `chqissueentry` x INNER JOIN chq_bkno_list y ON (x.chqno = y.id) INNER JOIN chq_rqentry z ON (x.reqno = z.id) INNER JOIN mstr_emp m ON (x.created_by = m.id) INNER JOIN prj_supplier n ON n.id = z.prtynm WHERE x.approvestatus NOT IN ('1','6')  AND x.prj_id='$prjnm' ", //AND a.sub_project_id= '$subPrj'

                    "LCAssignment" => "SELECT 'LC Discounting' AS request_for, x.id as pmtRqId,   x.lcd_uniqueId  AS ReqNumber, y.supplier_name AS pymmentTo, x.totl_amt_discunt as ReqAmount, x.created_by AS payreq_by_id, x.created_dt  AS EntryDate, m.fullname   FROM `fin_lc_discunt` x INNER JOIN prj_supplier y ON (x.suplr_id = y.id) INNER JOIN mstr_emp m ON (x.created_by = m.id) WHERE x.aproval_status  NOT IN ('1','6') AND x.prj_id='$prjnm'", //AND a.sub_project_id= '$subPrj'
                    
                    "Bill_Discounting" => "SELECT 'Bill Discounting' AS request_for, x.id as pmtRqId,   x.discount_req_no  AS ReqNumber, y.companynm AS pymmentTo, x.request_amount as ReqAmount, x.created_by AS payreq_by_id, x.created_on  AS EntryDate, m.fullname   FROM `fin_rxil_discounting` x INNER JOIN prj_creditor y ON (x.finacer_id = y.id) INNER JOIN mstr_emp m ON (x.created_by = m.id) WHERE x.status  NOT IN ('1','6') AND x.prj_id='$prjnm'", //AND a.sub_project_id= '$subPrj'
                ];

                // Execute each query and combine results
                foreach ($queries as $sourceName => $query) {
                    $result = mysqli_query($con, $query);
                    if (!$result) {
                        die("Query failed: " . mysqli_error($con));
                    }

                    while ($row = mysqli_fetch_object($result)) {
                        $row->source_name = $sourceName; // Add source name for identification
                        $combinedResults[] = $row;
                    }
                }

                // Grand total variable
                $grandTotalPayReq = 0.00; ?>
                <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
                    <thead style="position: sticky; top: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th class="text-center" style="background-color:#dad9d1;">Sl. No.</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request Type</th>
                            <th class="text-center" style="background-color:#dad9d1;width:200px">Request Number</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request For</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request Date</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request By</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sl = 0;
                        foreach ($combinedResults as $row) {
                            $sl++;
                            $pymmentTo = '----';
                            $payreq_id = $row->pmtRqId;
                            $payreqnum = $row->ReqNumber;
                            $EntryDate = date($dateFormat, strtotime($row->EntryDate));
                            $payreq_amt = $row->ReqAmount;

                            $grandTotalPayReq += $payreq_amt; // Update grand total
                            $payreq_by = $row->fullname;
                            $request_type = $row->request_for; // The column name might differ, ensure correct mapping
                            if (in_array($request_type, ['Vendor', 'Transporter', 'Supplier', 'LC Discounting','Bill Discounting'])) {
                                $pymmentTo = $row->pymmentTo;
                            } else if ($request_type == "Others") {

                                $prclrid = $row->prtclr;
                                if ($prclrid != 0) {
                                    $sql = mysqli_query($con, " SELECT `lnkwith`, `col_nm`  FROM `fin_grouping_subtype`  WHERE `id` = '$row->othrhead' ");

                                    if ($sql && mysqli_num_rows($sql) > 0) {
                                        $res = mysqli_fetch_object($sql);
                                        $lnkwith = $res->lnkwith;
                                        $col_nm = $res->col_nm;

                                        $gtprtclr = mysqli_query($con, " SELECT `id`, `$col_nm`  FROM `$lnkwith`  WHERE `id` = '$prclrid' ");

                                        if ($gtprtclr && mysqli_num_rows($gtprtclr) > 0) {
                                            $fthprtclr = mysqli_fetch_object($gtprtclr);
                                            $pymmentTo = $fthprtclr->$col_nm;
                                        } else {
                                            $pymmentTo = "Details Not Found";
                                        }
                                    } else {
                                        $pymmentTo = "Invalid Other Head Details";
                                    }
                                } else {
                                    $pymmentTo = "Not Available";
                                }
                            } else if ($request_type == "Expense" || $request_type == 'Journal Expense') {
                                $pymmentTo = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$row->pymmentTo");
                            } else if ($request_type == "Rent") {
                                $client = $row->client;
                                $pymmentTo = $db->shownamefromidAlt("companynm", "prj_creditor", "id='$client'");
                            } else if ($request_type == "Cheque") {
                                $propstyp = $row->propstyp;
                                $prpsnm = $row->prpsnm;
                                
                                if($propstyp == '1' && $prpsnm == '1'){
                                    $pymmentTo = $row->pymmentTo;
                                }else{
                                    $pymmentTo = $row->prpsother;
                                }
                            }
                        ?>
                            <tr>
                                <td class="text-center"><?php echo $sl; ?></td>
                                <td class="text-center"><?php echo $request_type; ?></td>
                                <td class="text-center"><?php echo breakLineWithSpace($payreqnum); ?></td>
                                <td class="text-left"><?php echo breakLineWithSpace($pymmentTo); ?></td>
                                <td class="text-center"><?php echo $EntryDate; ?></td>
                                <td class="text-left"><?php echo $payreq_by; ?></td>
                                <td class="text-right"><?php echo $db->formatIndianCurrencySP($payreq_amt, '1'); ?></td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                    <tfoot style="position: sticky; bottom: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th colspan="5" class="text-right" style="font-weight:bold;">Grand Total</th>
                            <th colspan='6' class="text-right" style="font-weight:bold;"><?php echo $db->formatIndianCurrencySP($grandTotalPayReq, '1'); ?></th>
                        </tr>
                        </tooft>
                </table>
            <?php
            } else if ($subAction == 'PA01-SP') {  ?>
                <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
                    <thead style="position: sticky; top: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th class="text-center" style="vertical-align:middle;background-color:#dad9d1;">Sl. No.</th>
                            <th class="text-center" style="vertical-align:middle;background-color:#dad9d1;">Request For</th>
                            <th class="text-center" style="vertical-align:middle;background-color:#dad9d1;width:200px">Request Number</th>
                            <th class="text-center" style="vertical-align:middle;background-color:#dad9d1;">Assign to (Payee Name) </th>
                            <th class="text-center" style="vertical-align:middle;background-color:#dad9d1;">Assign Date</th>
                            <th class="text-center" style="vertical-align:middle;background-color:#dad9d1;">Status</th>
                            <th class="text-center" style="vertical-align:middle;background-color:#dad9d1;">Status Details</th>
                            <th class="text-center" style="vertical-align:middle;background-color:#dad9d1;">Assign Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        function calculateAssignedAmounts($table, $request_for, $paid_amount_column, $adionlCondition, $con)
                        {
                            $sql = "SELECT x.id AS EntId, x.$paid_amount_column AS PaidAmnt, y.preqnum AS PayRequestNum, y.pay_approval_stat, y.trnscto, r.transac_dt AS BankTranscDate , y.payee_nm,y.confirmation_status,y.confirmation_stage,y.frst_apprv FROM $table x  INNER JOIN fin_payment_entry y ON y.id = x.payent_id  INNER JOIN fin_banking_imports r ON y.bnkimprt_id = r.id  WHERE y.trnscto = '$request_for' AND y.trnsc_type = 'Debit' $adionlCondition  AND y.pay_approval_stat IN ('0', '1') ";

                            $sqAssignEnt = mysqli_query($con, $sql);

                            $assignments = []; // Array to hold assignment data

                            if ($sqAssignEnt) {
                                while ($res = mysqli_fetch_object($sqAssignEnt)) {
                                    $PayAssignAmnt = $res->PaidAmnt;
                                    $pay_approval_stat = $res->pay_approval_stat;
                                    
                                     $stat = $res->confirmation_status;
                                     $emplid = $res->frst_apprv;
                                     $url = "finance/bankassign/confirmation_approval.php";
                                     $menuid = getMenuById($con, $url);
                                     $deptid = getdeptid($con, $emplid);
                                     $stage_no = $res->confirmation_stage;
                                     $prjid = '';
                                     $sprjid = '';
                                     $request_amount = '';
                                     $dtlstable = "payment_assign_cnfm_htry"; // history table name
                                     $dtlsrefidcol = "parent_id"; // history table foreign key
                                     $getfield_id = "stat_msg_by"; // history table approval id store feild
                                     $dtlsstatuscol = "status"; // history table approval status
                                     $tblid = "id"; // primary key of main table
                                     $refid = $res->payentid;
                                     $stageColumnHistory = "aprvstg";
                                     $org_id = '';
                                     if ($stat == '0') {
                                        $status = 'Request Raised';
                                     } elseif ($stat != '1') {
                                        $status = getstatus($con, 'payment_assign_cnfm_htry', 'parent_id', $res->payentid, 'stage_remark', 'status');
                                        $status = $status;
                                     } elseif ($stat == '1') {
                                        $status = 'Approved';
                                     }
                                     
                                     if ($stat == 0 || $stat == 2) {
                                        $sts_Dtls =  payliststatuswith($con, $menuid, $stage_no, $stat, $prjid, $sprjid, $deptid, $request_amount, $emplid, $dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory, $org_id);
                                     } else {
                                        $sts_Dtls = statuswithother($con, 'payment_assign_cnfm_htry', 'parent_id', $res->payentid, $stat, 'stat_msg_by');
                                     }
                                    $payee_nm = $res->payee_nm;
                                    if ($pay_approval_stat == '1') {
                                        $sts_msg = 'Pending for Final Assign';
                                    } else if ($pay_approval_stat == '0') {
                                        $sts_msg = 'Pending for Inistial Assign';
                                    }
                                    $assignments[] = [
                                        'PayAssignAmnt' => $PayAssignAmnt,
                                        'payee_nm' => $payee_nm,
                                        'PayRequestNum' => $res->PayRequestNum ? $res->PayRequestNum : 'Not Available',
                                        'BankTranscDate' => $res->BankTranscDate,
                                        'sts_msg' => $sts_msg,
                                        'sts_Dtls' => $sts_Dtls,
                                        'status' => $status,
                                    ];
                                }
                            }
                            return $assignments; // Return only assignments
                        }
                        $AssignAllAmountSubprj = 0;
                        $categories = [
                            ['table' => 'fin_payment_entry_vendor', 'request_for' => 'Vendor', 'paid_amount_column' => 'paid_amnt', 'condition' => " AND x.prjct_name ='$prjnm'  "], //AND x.subprjct_nm ='$subPrj'
                            ['table' => 'fin_payment_entry_others', 'request_for' => 'Others', 'paid_amount_column' => 'paid_othr_amt', 'condition' => " AND x.prj_name ='$prjnm'  "], //AND x.sprj_name ='$subPrj'
                            ['table' => 'fin_payment_entry_transporter', 'request_for' => 'Transporter', 'paid_amount_column' => 'paidamnt', 'condition' => " AND x.prjctnm ='$prjnm'  "], //AND x.subprjnm ='$subPrj'
                            ['table' => 'fin_payment_entry_supplier', 'request_for' => 'Supplier', 'paid_amount_column' => 'paid_amount', 'condition' => " AND x.prj_name ='$prjnm'  "], //AND x.subprjid ='$subPrj'
                            ['table' => 'fin_payment_entry_rent', 'request_for' => 'Rent', 'paid_amount_column' => 'paid_rent_amt', 'condition' => " AND x.prjct ='$prjnm'  "], //AND x.sub_prj ='$subPrj'
                            ['table' => 'fin_payment_entry_expense', 'request_for' => 'Expense', 'paid_amount_column' => 'paid_exp_amt', 'condition' => " AND x.prjct ='$prjnm'  "], //AND x.sub_prjct ='$subPrj'
                            ['table' => 'fin_payment_entry_lc', 'request_for' => 'LC_Processing', 'paid_amount_column' => 'total_amt', 'condition' => " AND x.prj_id ='$prjnm'  "], //AND x.sub_prjct ='$subPrj'
                            ['table' => 'fin_payment_entry_chq', 'request_for' => 'Cheque', 'paid_amount_column' => 'paid_amnt', 'condition' => " AND x.prj_id ='$prjnm'  "], //AND x.sub_prjct ='$subPrj'
                            ['table' => 'fin_payment_entry_rxil', 'request_for' => 'Bill_Discounting', 'prjandsprj' => "x.prj_id AS PrjId, x.subprj_id AS SprjId", 'paid_amount_column' => 'total_amount', 'condition' => " AND x.prj_id ='$prjnm'"],
                        ];

                        $sl = 0;
                        foreach ($categories as $category) {
                            $assignments = calculateAssignedAmounts($category['table'], $category['request_for'], $category['paid_amount_column'], $category['condition'], $con);

                            foreach ($assignments as $assignment) {
                                $sl++;
                                $AssignAllAmountSubprj += $assignment['PayAssignAmnt'];

                                echo '<tr>
                                  <td class="text-center" style="vertical-align:middle">' . $sl . '</td>
                                  <td class="text-center" style="vertical-align:middle">' . $category['request_for'] . '</td>
                                  <td class="text-center" style="vertical-align:middle">' . breakLineWithSpace($assignment['PayRequestNum']) . '</td>
                                  <td class="text-left" style="vertical-align:middle">' . $assignment['payee_nm'] . '</td>
                                  <td class="text-center" style="vertical-align:middle">' . date($dateFormat, strtotime($assignment['BankTranscDate'])) . '</td>
                                  <td class="text-center" style="vertical-align:middle">' . $assignment['sts_msg'] . '</td>
                                  <td class="text-center" style="vertical-align:middle">' . $assignment['sts_Dtls'] . '</td>
                                  <td class="text-right" style="vertical-align:middle">' . $db->formatIndianCurrencySP($assignment['PayAssignAmnt'], '1') . '</td>
                                </tr>';
                            }
                        }

                        ?>
                    </tbody>
                    <tfoot style="position: sticky; bottom: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th colspan="6" class="text-right" style="font-weight:bold;">Grand Total</th>
                            <th colspan="2" class="text-right" style="font-weight:bold;"><?php echo $db->formatIndianCurrencySP($AssignAllAmountSubprj, '1'); ?></th>
                        </tr>
                    </tfoot>
                </table>
            <?php
            } else if ($subAction == 'PBNK-SP') { // done only pending Excel

                $sqlBnkimpSplr_pr = mysqli_query($con, "SELECT b.request_for,a.payreq_id, a.sreqnum AS pr_num,b.pr_num as Mainpr_num,b.payreq_status, a.reqamt AS payreq_amt, z.supplier_name as pmtFor, b.payreq_dt,m.fullname, c.prjctnm, c.sprjctnm FROM fin_payment_request_supplier_pr a INNER JOIN fin_payment_request_supplier c ON (c.payreq_id = a.payreq_id) INNER JOIN fin_all_pay_request b ON (a.payreq_id = b.pay_request_id) LEFT JOIN prj_supplier z ON (z.id =b.party_name) LEFT JOIN mstr_emp m ON (m.id = b.payreq_by_id) WHERE a.reqamt != '0' AND b.payreq_status = '1' AND c.prjctnm = '$prjnm' AND b.payreq_dt > '2024-01-01'  AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry x WHERE a.sreqnum = x.preqnum AND x.pay_approval_stat NOT IN ('3','6') AND x.trnsc_type ='Debit') AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry_supplier y  INNER JOIN fin_payment_entry u ON (u.id = y.payent_id)  WHERE a.payreq_id = y.pay_rqst_id AND u.pay_approval_stat NOT IN ('3','6') AND u.trnsc_type ='Debit') "); //AND c.sprjctnm = '$subPrj'

                $sqlBnkimpSplr_tr = mysqli_query($con, "SELECT b.request_for,a.payreq_id, a.streqnum AS pr_num,b.pr_num as Mainpr_num,b.payreq_status, a.trans_req AS payreq_amt, z.supplier_name as pmtFor, b.payreq_dt,m.fullname, c.prjctnm, c.sprjctnm FROM fin_payment_request_supplier_transport a INNER JOIN fin_payment_request_supplier c ON (c.payreq_id = a.payreq_id) INNER JOIN fin_all_pay_request b ON (a.payreq_id = b.pay_request_id) LEFT JOIN prj_supplier z ON (z.id =b.party_name) LEFT JOIN mstr_emp m ON (m.id = b.payreq_by_id) WHERE a.trans_req != '0' AND b.payreq_status = '1' AND c.prjctnm = '$prjnm'  AND b.payreq_dt > '2024-01-01'  AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry x WHERE a.streqnum = x.preqnum  AND x.pay_approval_stat NOT IN ('3','6') AND x.trnsc_type ='Debit') AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry_supplier y  INNER JOIN fin_payment_entry u ON (u.id = y.payent_id)  WHERE a.payreq_id = y.pay_rqst_id AND u.pay_approval_stat NOT IN ('3','6') AND u.trnsc_type ='Debit')"); //AND c.sprjctnm = '$subPrj'

                $sqlBnkimpVendor = mysqli_query($con, "SELECT f.id, f.pay_request_id, f.pr_num AS pr_num, f.payreq_amt, f.payreq_dt, f.request_for, x.vendornm, m.fullname, v.vendor_name as pmtFor FROM fin_all_pay_request f INNER JOIN fin_payment_request_vendor x ON f.pay_request_id = x.payreq_id LEFT JOIN mstr_emp m ON m.id = f.payreq_by_id LEFT JOIN prj_vendor v ON (v.id = x.vendornm) WHERE f.request_for LIKE '%Vendor%' AND f.payreq_status = '1' AND f.payreq_dt > '2024-01-01' AND f.project_id = '$prjnm'  AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry a WHERE f.pr_num = a.preqnum AND a.pay_approval_stat NOT IN ('3','6') AND a.trnsc_type ='Debit') AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry_vendor b INNER JOIN fin_payment_entry u ON (u.id = b.payent_id) WHERE f.pay_request_id = b.pay_rqst_id  AND u.pay_approval_stat NOT IN ('3','6') AND u.trnsc_type ='Debit') "); //AND f.sub_prj = '$subPrj'

                $sqlBnkimpOthr = mysqli_query($con, "SELECT a.pay_request_id, a.pr_num, a.payreq_dt, a.request_for, a.payreq_amt, a.payreq_status, b.id, b.othrhead, b.prtclr, b.reqst_amt as FromOthReqAmt, m.fullname FROM `fin_all_pay_request` a INNER JOIN `fin_payment_request_others` b ON (a.pay_request_id = b.payreq_id) LEFT JOIN `mstr_emp` m ON (m.id= a.payreq_by_id)  WHERE `request_for` LIKE 'Others' AND a.payreq_status = '1' AND b.prjid = '$prjnm'  AND a.payreq_dt > '2024-01-01' AND NOT EXISTS( SELECT 1 FROM fin_payment_entry x WHERE a.pr_num = x.preqnum AND x.pay_approval_stat NOT IN ('3','6') AND x.trnsc_type ='Debit') AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry_others y INNER JOIN fin_payment_entry u ON (u.id = y.payent_id)    WHERE a.pay_request_id = y.pay_rqst_id AND u.pay_approval_stat NOT IN ('3','6') AND u.trnsc_type ='Debit') ");  // AND b.subprj_id = '$subPrj'

                $sqlBnkimpTrans =  mysqli_query($con, "SELECT a.pay_request_id AS pmtRqId,a.request_for,a.pr_num AS pr_num, b.prjid, b.subprj_id,a.payreq_dt AS payreq_dt,a.payreq_amt AS payreq_amt,a.payreq_status,a.payreq_by_id, m.fullname,tj.transport_name AS pmtFor FROM fin_all_pay_request a INNER JOIN fin_payment_request_transporter b ON b.payreq_id = a.pay_request_id LEFT JOIN mstr_emp m ON (m.id = a.payreq_by_id) LEFT JOIN prj_transport tj ON (tj.id = b.trnsprtnm) WHERE a.payreq_status='1' AND b.prjid = '$prjnm' AND a.payreq_dt > '2024-01-01' AND NOT EXISTS( SELECT 1 FROM fin_payment_entry x WHERE a.pr_num = x.preqnum AND x.pay_approval_stat NOT IN ('3','6') AND x.trnsc_type ='Debit') AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry_transporter y INNER JOIN fin_payment_entry u ON (u.id = y.payent_id)  WHERE a.pay_request_id = y.pay_rqst_id AND u.pay_approval_stat NOT IN ('3','6') AND u.trnsc_type ='Debit')"); // AND b.subprj_id = '$subPrj'

                $sqlBnkimpRent = mysqli_query($con, "SELECT b.payreq_id AS pmtRqId,b.client, c.request_for,c.pr_num AS pr_num,b.p_id, b.sp_id,c.payreq_dt AS payreq_dt,b.rate AS payreq_amt,c.payreq_status,c.payreq_by_id, m.fullname FROM fin_payment_request_rent a INNER JOIN fin_payment_request_rent_details b ON a.id = b.last_rnt_req_id AND a.payreq_id = b.payreq_id INNER JOIN fin_all_pay_request c ON a.payreq_id = c.pay_request_id LEFT JOIN mstr_emp m ON (m.id = c.payreq_by_id) WHERE c.payreq_status='1' AND b.p_id='$prjnm' AND c.payreq_dt > '2024-01-01'  AND NOT EXISTS( SELECT 1 FROM fin_payment_entry x WHERE c.pr_num = x.preqnum AND x.pay_approval_stat NOT IN ('3','6') AND x.trnsc_type ='Debit') AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry_rent y INNER JOIN fin_payment_entry u ON (u.id = y.payent_id)   WHERE c.pay_request_id = y.pay_rqst_id  AND u.pay_approval_stat NOT IN ('3','6') AND u.trnsc_type ='Debit') "); //AND b.sp_id= '$subPrj'

                $sqlBnkimpExpense  = mysqli_query($con, "SELECT 'Expense' AS request_for, a.id AS pmtRqId, a.req_no AS pr_num, a.req_for AS pmtFor, a.project_id, a.sub_project_id, a.is_approve_show, a.total_amount AS payreq_amt,a.req_by AS payreq_by_id,a.created_on AS payreq_dt, m.fullname FROM exp_payment_request a LEFT JOIN mstr_emp m ON (m.id = a.req_by) WHERE a.is_approve_show ='1' AND a.project_id='$prjnm' AND a.created_on > '2024-01-01'  AND NOT EXISTS( SELECT 1 FROM fin_payment_entry x WHERE a.req_no = x.preqnum AND x.pay_approval_stat NOT IN ('3','6') AND x.trnsc_type ='Debit') AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry_expense y INNER JOIN fin_payment_entry u ON (u.id = y.payent_id)   WHERE a.id = y.pay_rqst_id  AND u.pay_approval_stat NOT IN ('3','6') AND u.trnsc_type ='Debit') "); //AND a.sub_project_id= '$subPrj'

                $sqlBnkimpLC_Discounting  = mysqli_query($con, "SELECT 'LC_Discounting' AS request_for, x.id AS pmtRqId, x.lcd_uniqueId AS pr_num, y.supplier_name AS pmtFor, x.id,x.lcd_uniqueId,x.lc_no_id, x.created_dt AS payreq_dt ,x.prj_id,x.subprj_id,x.totl_amt_discunt AS payreq_amt ,x.aproval_status, m.fullname FROM `fin_lc_discunt` x INNER JOIN prj_supplier y ON (x.suplr_id = y.id) INNER JOIN mstr_emp m ON (x.created_by = m.id) WHERE x.aproval_status ='1' AND x.prj_id='$prjnm' AND NOT EXISTS( SELECT 1 FROM fin_payment_entry u WHERE x.lcd_uniqueId = u.preqnum AND u.pay_approval_stat NOT IN ('3','6') AND u.trnsc_type ='Debit') AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry_lc y INNER JOIN fin_payment_entry v ON (v.id = y.payent_id)   WHERE x.id = y.pay_rqst_id  AND v.pay_approval_stat NOT IN ('3','6') AND v.trnsc_type ='Debit') "); //AND a.sub_project_id= '$subPrj'

                $sqlBnkimpCheque  = mysqli_query($con, "SELECT 'Cheque' AS request_for, x.id AS pmtRqId, z.chquniqnm AS pr_num,z.propstyp,z.prpsnm,z.prpsother, n.supplier_name AS pmtFor, x.id as chqIssueEntryId, x.chqno as chqBokNoId,x.subprj_id, x.prj_id, x.reqno as chqReqEntid, x.amount AS payreq_amt, x.created_on AS payreq_dt , y.no_ofchq, z.chquniqnm, x.approvestatus, m.fullname FROM `chqissueentry` x INNER JOIN chq_bkno_list y ON (x.chqno = y.id) INNER JOIN chq_rqentry z ON (x.reqno = z.id) INNER JOIN mstr_emp m ON (x.created_by = m.id) INNER JOIN prj_supplier n ON n.id = z.prtynm WHERE x.approvestatus ='1' AND x.prj_id='$prjnm'  AND NOT EXISTS( SELECT 1 FROM fin_payment_entry u WHERE z.chquniqnm = u.preqnum AND u.pay_approval_stat NOT IN ('3','6') AND u.trnsc_type ='Debit') AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry_chq t INNER JOIN fin_payment_entry v ON (v.id = t.payent_id)   WHERE x.id = t.chqno  AND v.pay_approval_stat NOT IN ('3','6') AND v.trnsc_type ='Debit') "); //AND a.sub_project_id= '$subPrj'

                $sqlBnkimpBillDiscount  = mysqli_query($con, "SELECT 'Bill Discount' AS request_for, x.id AS pmtRqId, x.discount_req_no AS pr_num, x.finacer_id AS pmtFor, x.request_amount AS payreq_amt, x.created_on AS payreq_dt, m.fullname,  FROM `fin_rxil_discounting` x  INNER JOIN mstr_emp m ON (x.created_by = m.id) WHERE x.status ='1' AND x.prj_id='$prjnm'  AND NOT EXISTS( SELECT 1 FROM fin_payment_entry u WHERE x.discount_req_no = u.preqnum AND u.pay_approval_stat NOT IN ('3','6') AND u.trnscto='Bill_Discounting' AND u.trnsc_type ='Debit') AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry_rxil t INNER JOIN fin_payment_entry v ON (v.id = t.payent_id)   WHERE x.id = t.pay_rqst_id  AND v.pay_approval_stat NOT IN ('3','6') AND v.trnscto='Bill_Discounting' AND v.trnsc_type ='Debit') "); //AND a.sub_project_id= '$subPrj'



                if (!$sqlBnkimpSplr_pr && !$sqlBnkimpSplr_tr && !$sqlBnkimpVendor && !$sqlBnkimpOthr && !$sqlBnkimpTrans && !$sqlBnkimpRent && !$sqlBnkimpExpense && !$sqlBnkimpLC_Discounting && !$sqlBnkimpCheque && !$sqlBnkimpBillDiscount ) {
                    die("Query failed: " . mysqli_error($con));
                } ?>
                <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
                    <thead style="position: sticky; top: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th class="text-center" style="background-color:#dad9d1;">Sl. No.</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request type</th>
                            <th class="text-center" style="background-color:#dad9d1;width:200px">Request Number</th>
                            <th class="text-center" style="background-color:#dad9d1;width:200px">Request for</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request Date</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request By</th>
                            <th class="text-center" style="background-color:#dad9d1;">Request Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Grand total variables
                        $grandTotalPayReq = 00.00;
                        $sl = 0;
                        function generateRows($con, $queryResult, $dateFormat, &$grandTotalPayReq, &$db, &$sl)
                        { // Pass by reference
                            while ($row = mysqli_fetch_object($queryResult)) {
                                $sl++;
                                $pmtFor = '---';
                                $request_for = $row->request_for;
                                if ($request_for == 'Supplier' || $request_for == 'Vendor' || $request_for == 'Transporter' || $request_for == 'Cheque' || $request_for == 'LC_Discounting' || $request_for == 'Bill_Discounting') {
                                    $pmtFor = $row->pmtFor;
                                } else if ($request_for == "Expense") {
                                    $pmtFor = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$row->pmtFor");
                                } else if ($request_for == "Others") {
                                    $prclrid = $row->prtclr;
                                    if ($prclrid != 0) {
                                        $sql = mysqli_query($con, " SELECT `lnkwith`, `col_nm`  FROM `fin_grouping_subtype`  WHERE `id` = '$row->othrhead' ");
                                        if ($sql && mysqli_num_rows($sql) > 0) {
                                            $res = mysqli_fetch_object($sql);
                                            $lnkwith = $res->lnkwith;
                                            $col_nm = $res->col_nm;
                                            $gtprtclr = mysqli_query($con, " SELECT `id`, `$col_nm`  FROM `$lnkwith`  WHERE `id` = '$prclrid' ");
                                            if ($gtprtclr && mysqli_num_rows($gtprtclr) > 0) {
                                                $fthprtclr = mysqli_fetch_object($gtprtclr);
                                                $pmtFor = $fthprtclr->$col_nm;
                                            } else {
                                                $pmtFor = "Details Not Found";
                                            }
                                        } else {
                                            $pmtFor = "Invalid Other Head Details";
                                        }
                                    } else {
                                        $pmtFor = "Not Available";
                                    }
                                } else if ($request_for == 'LC Entry') {
                                    $pmtFor = $row->purpose;
                                } else if ($request_for == 'Rent') {
                                    $client = $row->client;
                                    $pmtFor = $db->shownamefromidAlt("companynm", "prj_creditor", "id='$client'");
                                } else if($request_for == 'Cheque'){
                                    $propstyp = $row->propstyp;
                                    $prpsnm = $row->prpsnm;
                                    
                                    if($propstyp == '1' && $prpsnm == '1'){
                                        $pmtFor = $row->pmtFor;
                                    }else{
                                        $pmtFor = $row->prpsother;
                                    }
                                }

                                $payreqnum = isset($row->pr_num) ? $row->pr_num : 'NA';
                                $payreq_dt = date($dateFormat, strtotime($row->payreq_dt));
                                $payreq_amt = $row->payreq_amt;
                                $grandTotalPayReq += $payreq_amt; // This will now modify the global $grandTotalPayReq
                                $payreq_by = $row->fullname;

                        ?>
                                <tr>
                                    <td class="text-center" style="vertical-align: middle;"><?php echo $sl; ?></td>
                                    <td class="text-center" style="vertical-align: middle;"><?php echo $request_for; ?></td>
                                    <td class="text-center p-0 pt-1" style="vertical-align: middle;">
                                        <?php
                                        if ($request_for == 'Supplier') { ?>
                                            <label class="text-danger"><?php echo breakLineWithSpace($row->Mainpr_num); ?></label>
                                            <hr class="border border-danger border-2 opacity-50 p-0 b-0 mt-1">
                                        <?php }  ?>
                                        <?php echo breakLineWithSpace($payreqnum); ?>
                                    </td>
                                    <td class="text-center" style="vertical-align: middle;"><?php echo $pmtFor; ?></td>
                                    <td class="text-center" style="vertical-align: middle;"><?php echo $payreq_dt; ?></td>
                                    <td class="text-left" style="vertical-align: middle;"><?php echo $payreq_by; ?></td>
                                    <td class="text-right" style="vertical-align: middle;"><?php echo $db->formatIndianCurrencySP($payreq_amt, '1'); ?></td>
                                </tr>
                        <?php
                            }
                        }
                        generateRows($con, $sqlBnkimpSplr_pr, $dateFormat, $grandTotalPayReq, $db, $sl); // Pass reference
                        generateRows($con, $sqlBnkimpSplr_tr, $dateFormat, $grandTotalPayReq, $db, $sl); // Pass reference
                        generateRows($con, $sqlBnkimpVendor, $dateFormat, $grandTotalPayReq, $db, $sl); // Pass reference
                        generateRows($con, $sqlBnkimpOthr, $dateFormat, $grandTotalPayReq, $db, $sl);  // Pass reference
                        generateRows($con, $sqlBnkimpTrans, $dateFormat, $grandTotalPayReq, $db, $sl);  // Pass reference
                        generateRows($con, $sqlBnkimpRent, $dateFormat, $grandTotalPayReq, $db, $sl);  // Pass reference
                        generateRows($con, $sqlBnkimpExpense, $dateFormat, $grandTotalPayReq, $db, $sl);  // Pass reference
                        generateRows($con, $sqlBnkimpLC_Discounting, $dateFormat, $grandTotalPayReq, $db, $sl);  // Pass reference
                        generateRows($con, $sqlBnkimpCheque, $dateFormat, $grandTotalPayReq, $db, $sl);  // Pass reference
                        generateRows($con, $sqlBnkimpBillDiscount, $dateFormat, $grandTotalPayReq, $db, $sl);  // Pass reference

                        ?>
                    </tbody>
                    <tfoot style="position: sticky; bottom: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th colspan="5" class="text-right" style="font-weight:bold;">Grand Total</th>
                            <th colspan="2" class="text-right" style="font-weight:bold;"><?php echo $db->formatIndianCurrencySP($grandTotalPayReq, '1'); ?></th>
                        </tr>
                    </tfoot>
                </table>
            <?php
            }  ?>
        </div>
    </div>
<?php
}

else if ($action == "getSprj-Val_Crl") {
    // This Concept is Changed Previously this is based on the project and Subproject but Now as per ther requrment only Project wise is present
    if (isset($_POST['pageType']) && $_POST['pageType'] != '') {
        $editpageId = mysqli_real_escape_string($con, $_POST['pageType']);
        $extraCondition  = " AND x.pay_request_id !='$editpageId' ";
    } else {
        $extraCondition = '';
    }

    // Start session
    session_start();

    // Get POST parameters
    $p_id = $_POST['p_id'];
    $Sp_id = $_POST['Sp_id'] ?? '';

    // Initialize variables
    $variables = [
        'project_value' => 0,  // Project Value Sub-project wise
        'CrLimitID' => 0,      // Approved Project Crdit limit ID Sub-project Wise  
        'credit_amount' => 0,  //  Approved Proejct Credit Limit Amount Sub-project Wise

        'sprjReqApprovAmount' => 0, // Total  Approved Payment Request Amount (Vendor,Other, Transport, Suppllier,Rent,Expense By me, Lc, Cheq) with date >2024-01-01
        'sprjReqPendingAmount' => 0, // Total  Approved Payment Request Amount (Vendor,Other, Transport, Suppllier,Rent,Expense By me, Lc, Cheq)

        'sprjReqApvButNotAsignAmount' => 0, // Total Pending to assign Amount subprojec-filter basis ( Vendor,Other, Transport, Suppllier,Rent,Expense By me, Lc )
        'sprjReqBankingImpPending' => 0, // Request approved but banking import not done
        'TotImpsBalanceSubPrjBasis' => 0, // Subproject Wise In-process balance 

        'GrandTotSuprjBalance' => 0,   // Subproject wise balance after all calculation 

        'sprjWiseDRCRBalance' => 0, //  Subproject wise Debit /Credit Balance
        'sprjTotPaidBalance' => 0, // Sub-project wise total paid amount till now (Assign Approved =2)
        'totalCollAmt' => 0,    //  Subproject wise Collection Amount
    ];
    $AssignAllAmountSubprj = 0;
    $AssignPendingAmountSubprj = 0;
    $AssignApprovedAmountSubprj = 0;

    // Query for project valuation
    $squery = mysqli_query($con, "SELECT SUM(project_value) AS totProjectValue FROM `prj_valuation` WHERE `project_id` = '$p_id'  AND `approve_status` = 1 ORDER BY `project_id` DESC");
    if ($squery && mysqli_num_rows($squery) > 0) {
        $res = mysqli_fetch_object($squery);
        $variables['project_value'] = $res->totProjectValue;
    } else {
        $variables['project_value'] = '0.00';
    }

    // Query to get the Sub-project Wise credit Limit amount (Approved and Active)
    $squery2 = mysqli_query($con, "SELECT `id`, `credit_amount`,`credit_type` FROM `project_cr_limit` WHERE `status` = 1 AND `form_date` <= CURDATE() AND `exp_date` >= CURDATE()  AND `project_id` = '$p_id' ORDER BY `created_dt` DESC LIMIT 1");
    if ($squery2 && mysqli_num_rows($squery2) > 0) {
        $res = mysqli_fetch_object($squery2);
        $variables['credit_amount'] = $res->credit_amount;
        $variables['CrLimitID'] = $res->id;
        $variables['credit_type'] = $res->credit_type;
    } else {
        $variables['credit_amount'] = '0.00';
        $variables['credit_type'] = '';
    }

    if ($variables['project_value'] > 0 && $variables['credit_type'] == '3') { // This is implemented newly 02-03-2026 as If manully credit limit provided then after project value declare it will treated as Experied
        $variables['credit_amount'] = '0.000';
    }


    function calculateTotalAmounts($con, $Sp_id,  $p_id, $extraCondition)
    {
        $totalApprovedAmount = 0.0;
        $totalPendingAmount = 0.0;

        // Define the sectors with table and conditions
        $sectors = [
            'Vendor' => [
                'table' => 'fin_payment_request_vendor',
                'join' => 'INNER JOIN `fin_payment_request_vendor_subprj` z ON z.vndr_req_id = y.id AND z.payreqid = x.pay_request_id',
                'conditions' => " y.prjnm = '$p_id'  ", //x.sub_prj = '$Sp_id' AND
                'amount_column' => 'x.payreq_amt'  // Default column for this sector
            ],
            'others' => [
                'table' => 'fin_payment_request_others',
                'conditions' => " y.prjid = '$p_id' $extraCondition",  //y.subprj_id = '$Sp_id' AND
                'amount_column' => 'x.payreq_amt'  // Default column for this sector
            ],
            'Transporter' => [
                'table' => 'fin_payment_request_transporter',
                'conditions' => " y.prjid = '$p_id'",  //y.subprj_id = '$Sp_id' AND
                'amount_column' => 'x.payreq_amt'  // Default column for this sector
            ],
            'Supplier' => [
                'table' => 'fin_payment_request_supplier',
                'conditions' => "y.prjctnm = '$p_id' ", //AND y.sprjctnm = '$Sp_id'
                'amount_column' => 'y.ttl_reqamt'  // Corrected column for supplier sector
            ],
            'rent' => [
                'table' => 'fin_payment_request_rent',
                'join' => 'INNER JOIN fin_payment_request_rent_details z ON y.id = z.last_rnt_req_id AND y.payreq_id = z.payreq_id',
                'conditions' => "z.p_id = '$p_id' ", //AND z.sp_id = '$Sp_id'
                'amount_column' => 'z.rate'  // Corrected column for rent sector
            ]
        ];


        foreach ($sectors as $sector => $data) {


            $query = "SELECT {$data['amount_column']} AS amount, x.payreq_status, x.payreq_dt FROM `fin_all_pay_request` x INNER JOIN `{$data['table']}` y ON y.payreq_id = x.pay_request_id " . (isset($data['join']) ? $data['join'] : '') . " WHERE x.request_for LIKE '$sector' AND x.payreq_status !='6' AND " . $data['conditions']; // This extraCondition is only for while eidt so do not remove it (vendor only)
            //echo $query;echo "<hr>";
            $result = mysqli_query($con, $query);
            if ($result) {
                while ($res = mysqli_fetch_object($result)) {
                    // Add to approved amount (with date condition)
                    $dateObj = new DateTime($res->payreq_dt);
                    $comparisonDateObj = new DateTime('2024-01-01');
                    if ($res->payreq_status == '1' && ($dateObj > $comparisonDateObj) && $sector != 'Supplier') { // Supplier we did not consider becuase below is there seperatly
                        $totalApprovedAmount += $res->amount;
                    }
                    // Add to pending amount (without date condition)
                    if ($res->payreq_status != '1') {
                        $totalPendingAmount += $res->amount;
                    }
                }
            }
        }

        return [
            'totalApprovedAmount' => $totalApprovedAmount ?: '0.0',
            'totalPendingAmount' => $totalPendingAmount ?: '0.0',
        ];
    }
    // Call the function //###- Note:- This is returned Payment request of (vendor,others,Transporter,supplier,rent)
    $variablesSubprjFiltr = calculateTotalAmounts($con, $Sp_id, $p_id, $extraCondition);

    // Store the combined results in your variables
    $variables['sprjReqApprovAmount'] = $variablesSubprjFiltr['totalApprovedAmount'];
    $variables['sprjReqPendingAmount'] = $variablesSubprjFiltr['totalPendingAmount'];


    $sqExpBymeReq = mysqli_query($con, "SELECT a.total_amount,a.is_approve_show,a.req_no,a.created_on  FROM exp_payment_request a WHERE a.project_id='$p_id'  AND a.is_approve_show !='6'"); //AND a.sub_project_id='$Sp_id'
    $ExptotPendingReq = 0;
    $ExptotApproved = 0;
    if ($sqExpBymeReq) {
        while ($res = mysqli_fetch_object($sqExpBymeReq)) {
            $total_amount = $res->total_amount ?: '0.0';
            $is_approve_show = $res->is_approve_show;
            $created_on = $res->created_on;
            $dateObj = new DateTime($created_on);
            $comparisonDateObj = new DateTime('2024-01-01');
            if ($is_approve_show != '1') {   //  here not equal to 3 Menas Pending Status without date range 
                $ExptotPendingReq += $total_amount;
            }
            if ($is_approve_show == '1' && ($dateObj > $comparisonDateObj)) { //  here  equal to 3 Menas Approved Status With date range 
                $ExptotApproved += $total_amount;
            }
        }
    }




    $variables['sprjReqApprovAmount'] +=  ($ExptotApproved);  // This is total Approved Payment request (2024-01-01)  --- Subproject Filter 
    $variables['sprjReqPendingAmount'] += ($ExptotPendingReq); // This is total pending payment reqeust (2024-01-01)--- Subproject Filter


    // Below section for the Payment Assignment
    function calculateAssignedAmounts($table, $request_for, $paid_amount_column, $adionlCondition, $con)
    {
        $sql = " SELECT x.id AS EntId,  $paid_amount_column AS PaidAmnt, y.preqnum AS PayRequestNum,   x.pay_rqst_id AS PayRequestId,   y.pay_approval_stat,   r.transac_dt AS BankTranscDate,y.trnscto  FROM $table x  INNER JOIN fin_payment_entry y ON y.id = x.payent_id  INNER JOIN fin_banking_imports r ON y.bnkimprt_id = r.id   WHERE y.trnscto = '$request_for' AND y.trnsc_type = 'Debit' $adionlCondition  AND y.pay_approval_stat NOT IN ('3', '6')";

        $sqAssignEnt = mysqli_query($con, $sql);

        $amounts = [
            'AssignPendingAmount' => 0.0,
            'AssignApprovedAmount' => 0.0,
            'AssignAllAmountWithDateRange' => 0.0,
        ];

        if ($sqAssignEnt) {
            while ($res = mysqli_fetch_object($sqAssignEnt)) {
                $PaidAmnt = $res->PaidAmnt;
                $PayRequestNum = $res->PayRequestNum;
                $PayRequestId = $res->PayRequestId;
                $AssignStatus = $res->pay_approval_stat;
                $BankTranscDate = $res->BankTranscDate;

                // Add to pending by default, unless it is an approved record
                if ($AssignStatus == '0' || $AssignStatus == '1') {
                    $amounts['AssignPendingAmount'] += $PaidAmnt;
                }
                if ($AssignStatus == '2') {
                    $amounts['AssignApprovedAmount'] += $PaidAmnt;
                }
                // need changes here becuase here Expense payment not present in fin_all_pay_request 
                if ($BankTranscDate > '2024-01-01' && $request_for != 'Expense' && $request_for != 'LC_Discounting') {
                    // For approved payments, check if BankTranscDate and PayRequest conditions are met
                    if ((!empty($PayRequestNum)) || (!empty($PayRequestId) && $PayRequestId != '0')) {
                        $sqlCheck = "SELECT payreq_dt FROM fin_all_pay_request WHERE pay_request_id = '$PayRequestId' OR pr_num = '$PayRequestNum'";
                        $sqlCheckResult = mysqli_query($con, $sqlCheck);
                        if ($sqlCheckResult) {
                            while ($resCheck = mysqli_fetch_object($sqlCheckResult)) {
                                $payreq_dt = $resCheck->payreq_dt;
                                // Approved: Add to approved total only if both BankTranscDate and payreq_dt conditions are met
                                if ($payreq_dt > '2024-01-01') {
                                    $amounts['AssignAllAmountWithDateRange'] += $PaidAmnt;
                                }
                            }
                        }
                    }
                } else if ($BankTranscDate > '2024-01-01' && $request_for == 'Expense') {
                    if ((!empty($PayRequestNum)) || (!empty($PayRequestId) && $PayRequestId != '0')) {
                        $sqlCheck1 = "SELECT a.created_on AS payreq_dt FROM exp_payment_request a  WHERE a.id = '$PayRequestId' OR a.req_no = '$PayRequestNum'";
                        $sqlCheckResult1 = mysqli_query($con, $sqlCheck1);
                        if ($sqlCheckResult1) {
                            while ($resCheck = mysqli_fetch_object($sqlCheckResult1)) {
                                $payreq_dt1 = $resCheck->payreq_dt;
                                // Approved: Add to approved total only if both BankTranscDate and payreq_dt conditions are met
                                if ($payreq_dt1 > '2024-01-01') {
                                    $amounts['AssignAllAmountWithDateRange'] += $PaidAmnt;
                                }
                            }
                        }
                    }
                } else if ($BankTranscDate > '2024-01-01' && $request_for == 'LC_Discounting') {
                    if ((!empty($PayRequestNum)) || (!empty($PayRequestId) && $PayRequestId != '0')) {
                        $sqlCheck1 = "SELECT a.created_dt AS payreq_dt FROM fin_lc_discunt a  WHERE a.id = '$PayRequestId' OR a.lcd_uniqueId = '$PayRequestNum'";
                        $sqlCheckResult1 = mysqli_query($con, $sqlCheck1);
                        if ($sqlCheckResult1) {
                            while ($resCheck = mysqli_fetch_object($sqlCheckResult1)) {
                                $payreq_dt1 = $resCheck->payreq_dt;
                                // Approved: Add to approved total only if both BankTranscDate and payreq_dt conditions are meet
                                if ($payreq_dt1 > '2024-01-01') {
                                    $amounts['AssignAllAmountWithDateRange'] += $PaidAmnt;
                                }
                            }
                        }
                    }
                }
            }
        }
        return $amounts;
    }

    $vendorAssignment = calculateAssignedAmounts('fin_payment_entry_vendor', 'Vendor', 'r.transac_amt', " AND x.prjct_name ='$p_id'  ", $con); //AND x.subprjct_nm ='$Sp_id'
    $AssignAllAmountSubprj += $vendorAssignment['AssignAllAmountWithDateRange'];
    $AssignPendingAmountSubprj += $vendorAssignment['AssignPendingAmount'];
    $AssSpjV = $vendorAssignment['AssignPendingAmount'];
    $AssignApprovedAmountSubprj += $vendorAssignment['AssignApprovedAmount'];

    $OtherAssignment = calculateAssignedAmounts('fin_payment_entry_others', 'Others', 'r.transac_amt', " AND x.prj_name ='$p_id'  ", $con); //AND x.sprj_name ='$Sp_id'
    $AssignAllAmountSubprj += $OtherAssignment['AssignAllAmountWithDateRange'];
    $AssignPendingAmountSubprj += $OtherAssignment['AssignPendingAmount'];
    $AssSpjOth = $OtherAssignment['AssignPendingAmount'];
    $AssignApprovedAmountSubprj += $OtherAssignment['AssignApprovedAmount'];

    $TransAssignment = calculateAssignedAmounts('fin_payment_entry_transporter', 'Transporter', 'r.transac_amt', " AND x.prjctnm ='$p_id'  ", $con); //AND x.subprjnm ='$Sp_id'
    $AssignAllAmountSubprj += $TransAssignment['AssignAllAmountWithDateRange'];
    $AssignPendingAmountSubprj += $TransAssignment['AssignPendingAmount'];
    $AssSpjT = $TransAssignment['AssignPendingAmount'];
    $AssignApprovedAmountSubprj += $TransAssignment['AssignApprovedAmount'];

    // Supplier part Removed From here as the Supplier payment request have some different approach (One payment request having sub-payment child payments) #sree 14-02-2025

    $RentAssignment = calculateAssignedAmounts('fin_payment_entry_rent', 'Rent', 'r.transac_amt', " AND x.prjct ='$p_id' ", $con); //AND x.sub_prj ='$Sp_id'
    $AssignAllAmountSubprj += $RentAssignment['AssignAllAmountWithDateRange'];
    $AssignPendingAmountSubprj += $RentAssignment['AssignPendingAmount'];
    $AssSpjR = $RentAssignment['AssignPendingAmount'];
    $AssignApprovedAmountSubprj += $RentAssignment['AssignApprovedAmount'];

    $ExpBymeAssignment = calculateAssignedAmounts('fin_payment_entry_expense', 'Expense', 'r.transac_amt', " AND x.prjct ='$p_id'  ", $con); //AND x.sub_prjct ='$Sp_id'
    $AssignAllAmountSubprj += $ExpBymeAssignment['AssignAllAmountWithDateRange'];
    $AssignPendingAmountSubprj += $ExpBymeAssignment['AssignPendingAmount'];
    $AssSpjE = $ExpBymeAssignment['AssignPendingAmount'];
    $AssignApprovedAmountSubprj += $ExpBymeAssignment['AssignApprovedAmount'];



    // New Type of Supplier payment Reuqst Assign and banking import Checking #Sree 14-02-2025-----x-x-x-x-x-x-x-x--x-x-x-x--x-x-x-x--x
    $fin_payment_request_supplier_pr = []; // pending to banking import payment request ID's (payreq_id)
    $fin_payment_request_supplier_transport = []; // pending to banking import payment request ID's (payreq_id)
    $BankingImpPendingAmtSubprj = 0;

    $sqlReqSplr = mysqli_query($con, "SELECT x.pr_num AS mainPayreqNum, y.payreq_id, y.splrnm AS suplrNmid, y.prjctnm, y.sprjctnm, x.payreq_amt AS mainPayReqamnt, x.payreq_status, x.payreq_dt  FROM fin_all_pay_request x  INNER JOIN fin_payment_request_supplier y ON y.payreq_id = x.pay_request_id WHERE x.request_for LIKE 'Supplier'  AND x.payreq_status = '1'  AND y.prjctnm = '$p_id'  AND x.payreq_dt > '2024-01-01'  GROUP BY y.payreq_id "); //AND y.sprjctnm = '$Sp_id'

    // Check if any results exist
    if (mysqli_num_rows($sqlReqSplr) > 0) {
        while ($fetchReq = mysqli_fetch_object($sqlReqSplr)) {
            $mainPayreqNum = $fetchReq->mainPayreqNum;
            $payreq_id = $fetchReq->payreq_id;
            $mainPayReqamnt = $fetchReq->mainPayReqamnt;

            if ($payreq_id) {
                // Fetch supplier requests
                $sql_pr = mysqli_query($con, "SELECT payreq_id, sreqnum, po_num, subprjid, reqamt  FROM fin_payment_request_supplier_pr  WHERE payreq_id = '$payreq_id'  AND reqamt != '0' ");

                while ($fetch_pr = mysqli_fetch_array($sql_pr)) {
                    $sreqnum = $fetch_pr['sreqnum'];
                    $reqamt = $fetch_pr['reqamt'];

                    if (!empty($sreqnum) && $reqamt > 0) {
                        // Check if request is assigned
                        $sqlCheckAssign = mysqli_query($con, "SELECT 1 FROM fin_payment_entry x  INNER JOIN fin_payment_entry_supplier y ON x.id = y.payent_id  INNER JOIN fin_banking_imports b ON x.bnkimprt_id = b.id  WHERE x.preqnum = '$sreqnum'  AND x.pay_approval_stat NOT IN ('3','6')  AND x.trnsc_type ='Debit' LIMIT 1 ");

                        if (mysqli_num_rows($sqlCheckAssign) == 0) {
                            $BankingImpPendingAmtSubprj += $reqamt;
                            $fin_payment_request_supplier_pr[] = [
                                'reqNum' => $sreqnum,
                                'id' => $payreq_id,
                            ];
                        }
                    }
                }
                $sql_tr = mysqli_query($con, "SELECT payreq_id, streqnum, trans_req  FROM fin_payment_request_supplier_transport  WHERE trans_req != 0  AND payreq_id = '$payreq_id' ");
                while ($fetch_tr = mysqli_fetch_array($sql_tr)) {
                    $streqnum = $fetch_tr['streqnum'];
                    $trans_req = $fetch_tr['trans_req'];

                    if (!empty($streqnum) && $trans_req > 0) {
                        // Check if transport request is assigned
                        $sqlCheckAssign = mysqli_query($con, "SELECT 1 FROM fin_payment_entry x INNER JOIN fin_payment_entry_supplier y ON x.id = y.payent_id INNER JOIN fin_banking_imports b ON x.bnkimprt_id = b.id WHERE x.preqnum = '$streqnum' AND x.pay_approval_stat NOT IN ('3','6') AND x.trnsc_type ='Debit' LIMIT 1 ");

                        if (mysqli_num_rows($sqlCheckAssign) == 0) {
                            $BankingImpPendingAmtSubprj += $trans_req;
                            $fin_payment_request_supplier_transport[] = [
                                'reqNum' => $streqnum,
                                'id' => $payreq_id,
                            ];
                        }
                    }
                }
            }
        }
    }


    $sqlAssignPenSplr = mysqli_query($con, "SELECT b.transac_amt, x.pay_approval_stat FROM fin_payment_entry x INNER JOIN fin_payment_entry_supplier y ON x.id = y.payent_id INNER JOIN fin_banking_imports b ON x.bnkimprt_id = b.id WHERE y.prj_name = '$p_id'  AND x.pay_approval_stat NOT IN ('3','6') AND x.trnsc_type ='Debit'"); //AND y.subprjid = '$Sp_id'
    if (mysqli_num_rows($sqlAssignPenSplr) > 0) {
        while ($fetchAssign = mysqli_fetch_object($sqlAssignPenSplr)) {
            $transac_amt = $fetchAssign->transac_amt;
            $pay_approval_stat = $fetchAssign->pay_approval_stat;

            if ($pay_approval_stat == '0' || $pay_approval_stat == '1') {
                $AssignPendingAmountSubprj += $transac_amt;
                $AssSpjSu = $transac_amt;
            } else if ($pay_approval_stat == '2') {
                $AssignApprovedAmountSubprj += $transac_amt;
            }
        }
    }
    // End of new Supplier payment Request Assign and banking impoprt chekcing----------------x-x-x-x-x--x-x-x-x--x-x--x

    // LC PAYMENT ENTRY AND REQEUST START HEre
    $sqlAssignPenLCDiscount = mysqli_query($con, "SELECT x.id, x.bnkimprt_id, x.preqnum,x.trnscto,x.pay_approval_stat, y.prj_id, y.subprj_id, z.transac_amt, z.transac_dt FROM `fin_payment_entry` x INNER JOIN fin_payment_entry_lc y ON (x.id = y.payent_id) INNER JOIN fin_banking_imports z ON (z.id = x.bnkimprt_id) WHERE x.trnsc_type='Debit' AND x.trnscto ='LC_Processing' AND y.prj_id = '$p_id'  AND x.pay_approval_stat NOT IN ('3','6')"); //AND y.subprjid = '$Sp_id'
    if (mysqli_num_rows($sqlAssignPenLCDiscount) > 0) {
        while ($fetchAssignLc = mysqli_fetch_object($sqlAssignPenLCDiscount)) {
            $transac_amt = $fetchAssignLc->transac_amt;
            $pay_approval_stat = $fetchAssignLc->pay_approval_stat;

            if ($pay_approval_stat == '0' || $pay_approval_stat == '1') {
                $AssignPendingAmountSubprj += $transac_amt;
            } else if ($pay_approval_stat == '2') {
                // $AssignApprovedAmountSubprj += $transac_amt;
            }
        }
    }

    $sqlReqLc = mysqli_query($con, "SELECT x.id,x.lcd_uniqueId,x.lc_no_id, x.created_dt,x.prj_id,x.subprj_id,x.totl_amt_discunt,x.aproval_status FROM `fin_lc_discunt` x WHERE x.aproval_status !='6' AND x.prj_id='$p_id'"); //AND y.sprjctnm = '$Sp_id'

    // Check if any results exist
    if (mysqli_num_rows($sqlReqLc) > 0) {
        while ($fetchReq = mysqli_fetch_object($sqlReqLc)) {
            $lcd_uniqueId = $fetchReq->lcd_uniqueId;
            $lc_no_id = $fetchReq->lc_no_id;
            $totl_amt_discunt = $fetchReq->totl_amt_discunt;
            $aproval_status = $fetchReq->aproval_status;
            $created_dt = $fetchReq->created_dt;
            if ($aproval_status != '1') {
                $variables['sprjReqPendingAmount'] += $totl_amt_discunt;
            } else if ($aproval_status == '1' && $lcd_uniqueId != '' && $created_dt > '2024-01-01') {

                $sqlCheckAssignLCD = mysqli_query($con, "SELECT x.id, x.bnkimprt_id, x.preqnum,x.trnscto,x.pay_approval_stat, y.prj_id, y.subprj_id, z.transac_amt, z.transac_dt FROM `fin_payment_entry` x INNER JOIN fin_payment_entry_lc y ON (x.id = y.payent_id) INNER JOIN fin_banking_imports z ON (z.id = x.bnkimprt_id) WHERE x.trnsc_type='Debit' AND y.prj_id = '$p_id'  AND x.pay_approval_stat NOT IN ('3','6') AND x.preqnum = '$lcd_uniqueId'");

                if (mysqli_num_rows($sqlCheckAssignLCD) == 0) {
                    $BankingImpPendingAmtSubprj += $totl_amt_discunt;
                }
            }
        }
    }
    // LC PAYMENT ENTRY AND REQEUST END here

    // Cheq Assign request and Etnry start here
    $sqlReqChq = mysqli_query($con, "SELECT x.id as chqIssueEntryId, x.chqno as chqBokNoId,x.subprj_id, x.prj_id, x.reqno as chqReqEntid, x.amount as chqIssueAmount, x.created_on AS chqReqEntCretDt , y.no_ofchq, z.chquniqnm, x.approvestatus FROM `chqissueentry` x INNER JOIN chq_bkno_list y ON (x.chqno = y.id) INNER JOIN chq_rqentry z ON (x.reqno = z.id) WHERE x.approvestatus !='6' AND x.prj_id='$p_id'"); //AND y.sprjctnm = '$Sp_id'

    // Check if any results exist
    if (mysqli_num_rows($sqlReqChq) > 0) {
        while ($fetchReq = mysqli_fetch_object($sqlReqChq)) {
            $chqIssueEntryId = $fetchReq->chqIssueEntryId;
            $chqIssueAmount = $fetchReq->chqIssueAmount;
            $no_ofchq = $fetchReq->no_ofchq;
            $chquniqnm = $fetchReq->chquniqnm;
            $aproval_status = $fetchReq->approvestatus;
            $created_dt = $fetchReq->chqReqEntCretDt;

            if ($aproval_status != '1') {
                $variables['sprjReqPendingAmount'] += $chqIssueAmount;
            } else if ($aproval_status == '1' && $chqIssueEntryId != '' && $created_dt > '2024-01-01') {

                $sqlCheckAssignLCD = mysqli_query($con, "SELECT x.id, x.bnkimprt_id, x.preqnum,x.trnscto,x.pay_approval_stat, y.chqno, y.prj_id, y.subprj_id, z.transac_amt, z.transac_dt FROM `fin_payment_entry` x INNER JOIN fin_payment_entry_chq y ON (x.id = y.payent_id) INNER JOIN fin_banking_imports z ON (z.id = x.bnkimprt_id) WHERE x.trnsc_type='Debit' AND x.trnscto ='Cheque' AND y.prj_id = '$p_id'  AND x.pay_approval_stat NOT IN ('3','6') AND y.chqno ='$chqIssueEntryId'");

                if (mysqli_num_rows($sqlCheckAssignLCD) == 0) {
                    $BankingImpPendingAmtSubprj += $totl_amt_discunt;
                }
            }
        }
    };

    $sqlAssignPenCheAssignEnt = mysqli_query($con, "SELECT x.id, x.bnkimprt_id, x.preqnum,x.trnscto,x.pay_approval_stat, y.chqno, y.prj_id, y.subprj_id, z.transac_amt, z.transac_dt FROM `fin_payment_entry` x INNER JOIN fin_payment_entry_chq y ON (x.id = y.payent_id) INNER JOIN fin_banking_imports z ON (z.id = x.bnkimprt_id) WHERE x.trnsc_type='Debit' AND x.trnscto ='Cheque' AND y.prj_id = '$p_id'  AND x.pay_approval_stat NOT IN ('3','6')"); //AND y.subprjid = '$Sp_id'
    if (mysqli_num_rows($sqlAssignPenCheAssignEnt) > 0) {
        while ($fetchAssignLc = mysqli_fetch_object($sqlAssignPenCheAssignEnt)) {
            $transac_amt = $fetchAssignLc->transac_amt;
            $pay_approval_stat = $fetchAssignLc->pay_approval_stat;
            $chqissueEntid = $fetchAssignLc->chqno;

            if ($pay_approval_stat == '0' || $pay_approval_stat == '1') {
                $AssignPendingAmountSubprj += $transac_amt;
            } else if ($pay_approval_stat == '2') {
                // $AssignApprovedAmountSubprj += $transac_amt;
            }
        }
    }
    // Cheq Assign request and Etnry END here
    
    // Trade PAYMENT ENTRY AND REQEUST START Here
    $sqlAssignPenLCDiscount = mysqli_query($con, "SELECT x.id, x.bnkimprt_id, x.preqnum,x.trnscto,x.pay_approval_stat, y.prj_id, y.subprj_id, z.transac_amt, z.transac_dt FROM `fin_payment_entry` x INNER JOIN fin_payment_entry_rxil y ON (x.id = y.payent_id) INNER JOIN fin_banking_imports z ON (z.id = x.bnkimprt_id) WHERE x.trnsc_type='Debit' AND x.trnscto ='Bill_Discounting' AND y.prj_id = '$p_id'  AND x.pay_approval_stat NOT IN ('3','6')"); //AND y.subprjid = '$Sp_id'
    if (mysqli_num_rows($sqlAssignPenLCDiscount) > 0) {
        while ($fetchAssignLc = mysqli_fetch_object($sqlAssignPenLCDiscount)) {
            $transac_amt = $fetchAssignLc->transac_amt;
            $pay_approval_stat = $fetchAssignLc->pay_approval_stat;

            if ($pay_approval_stat == '0' || $pay_approval_stat == '1') {
                $AssignPendingAmountSubprj += $transac_amt;
            } else if ($pay_approval_stat == '2') {
                // $AssignApprovedAmountSubprj += $transac_amt;
            }
        }
    }

    $sqlReqLc = mysqli_query($con, "SELECT x.id,x.discount_req_no,x.finacer_id, x.created_on,x.prj_id,x.subprj_id,x.request_amount,x.status FROM `fin_rxil_discounting` x WHERE x.status !='6' AND x.prj_id='$p_id'"); //AND y.sprjctnm = '$Sp_id'

    // Check if any results exist
    if (mysqli_num_rows($sqlReqLc) > 0) {
        while ($fetchReq = mysqli_fetch_object($sqlReqLc)) {
            $rxild_uniqueId = $fetchReq->discount_req_no;
            //$lc_no_id = $fetchReq->finacer_id;
            $totl_amt_discunt = $fetchReq->request_amount;
            $aproval_status = $fetchReq->status;
            $created_dt = $fetchReq->created_on;
            if ($aproval_status != '1') {
                $variables['sprjReqPendingAmount'] += $totl_amt_discunt;
            } else if ($aproval_status == '1' && $rxild_uniqueId != '' && $created_dt > '2024-01-01') {

                $sqlCheckAssignLCD = mysqli_query($con, "SELECT x.id, x.bnkimprt_id, x.preqnum,x.trnscto,x.pay_approval_stat, y.prj_id, y.subprj_id, z.transac_amt, z.transac_dt FROM `fin_payment_entry` x INNER JOIN fin_payment_entry_rxil y ON (x.id = y.payent_id) INNER JOIN fin_banking_imports z ON (z.id = x.bnkimprt_id) WHERE x.trnsc_type='Debit' AND y.prj_id = '$p_id'  AND x.pay_approval_stat NOT IN ('3','6') AND x.preqnum = '$rxild_uniqueId'");

                if (mysqli_num_rows($sqlCheckAssignLCD) == 0) {
                    $BankingImpPendingAmtSubprj += $totl_amt_discunt;
                }
            }
        }
    }
    // Trade PAYMENT ENTRY AND REQEUST END here


    $variables['sprjTotPaidBalance'] = $AssignApprovedAmountSubprj;

    // Calculate overall balances
    $variables['sprjReqApvButNotAsignAmount'] = $AssignPendingAmountSubprj;   // Pending to Assign

    $variables['sprjReqBankingImpPending'] = $variables['sprjReqApprovAmount'] - $AssignAllAmountSubprj;  // Banking Import Pending
    if ($variables['sprjReqBankingImpPending'] < 0) $variables['sprjReqBankingImpPending'] = 0;
    $variables['sprjReqBankingImpPending'] += $BankingImpPendingAmtSubprj; // Supplier payment Request banking import adding 

    $variables['TotImpsBalanceSubPrjBasis'] = $variables['sprjReqPendingAmount'] + $variables['sprjReqBankingImpPending'] + $variables['sprjReqApvButNotAsignAmount'];


    $sprjCrBalanceQ = mysqli_query($con, "SELECT SUM(a.tot_EI_amnt) as collection_amount FROM `prj_billprint_ei` a  WHERE a.EI_inv_no != '' AND a.approve_status = '7' AND a.billprint_type !='1'  AND a.project_id = '$p_id' "); //AND a.sp_id = '$Sp_id'

    if ($sprjCrBalanceQ) {
        $result = mysqli_fetch_object($sprjCrBalanceQ);  // Fetch the result directly as an object
        if ($result) {
            $variables['totalCollAmt'] = $result->collection_amount;  // Assign the collection amount to the variable
        } else {
            $variables['totalCollAmt'] = 0;  // In case no rows are returned, set to 0
        }
    } else {
        $variables['totalCollAmt'] = 0;
    }

    $sprjWiseDRCRBalance = ($variables['totalCollAmt'] - ($variables['sprjTotPaidBalance']));
    $variables['sprjWiseDRCRBalance'] = $sprjWiseDRCRBalance;
    $variables['sprjWiseDRCRBalance_sw'] = abs($sprjWiseDRCRBalance) . ($sprjWiseDRCRBalance < 0 ? ' Dr' : ($sprjWiseDRCRBalance > 0 ? ' Cr' : ''));

    $OverAllBalance = ($sprjWiseDRCRBalance - $variables['TotImpsBalanceSubPrjBasis']) + $variables['credit_amount'];
    // if ($OverAllBalance > $variables['project_value']) {
    //     $OverAllBalance =  $variables['project_value'];
    // } changed as per janmejay said to show balance in negative
    $variables['GrandTotSuprjBalance'] = $OverAllBalance;
    $variables['GrandTotSuprjBalance_SW'] = abs($OverAllBalance) . ($OverAllBalance < 0 ? ' Dr' : ($OverAllBalance > 0 ? ' Cr' : ''));

    $variables['fin_payment_request_supplier_pr'] = $fin_payment_request_supplier_pr; // Penidng banking import Array sending only for Suplr testing purpose
    $variables['fin_payment_request_supplier_transport'] = $fin_payment_request_supplier_transport; // Penidng banking import Array sending only for Suplr testing purpose

    // Return response
    $variables['AssSpjV']   = $AssSpjV;
    $variables['AssSpjOth'] = $AssSpjOth;
    $variables['AssSpjT']   = $AssSpjT;
    $variables['AssSpjR']   = $AssSpjR;
    $variables['AssSpjE']   = $AssSpjE;
    $variables['AssSpjSu']  = $AssSpjSu;
    echo json_encode($variables);
} else if ($action == "SubPrjCrlView") {
    if (isset($_POST['pageType']) && $_POST['pageType'] != '') {
        $editpageId = mysqli_real_escape_string($con, $_POST['pageType']);
        $extraCondition  = "  ";
    } else {
        $extraCondition = '';
    }

    $cr_limit_id = $_POST['variable1'];
    $prjnmId = $_POST['variable2'];
    $subPrjId = $_POST['variable3'] ?? '';

    // Fetch project credit limit details
    $qry = mysqli_query($con, "SELECT * FROM `project_cr_limit` WHERE `id` = '$cr_limit_id'");
    $data = mysqli_fetch_object($qry);
    $rows = mysqli_num_rows($qry);
    if ($rows <= 0) {
        echo "<h3 class='text-center'>No data found</h3>";
    } else {
        $stageNo = $data->stageNo;
        $statusLi = $data->status;
        $created_by23 = $data->created_by;

        // Fetch project name
        // $subprjname = $db->shownamefromidAlt('spname', 'prj_subproject', "id=$data->sprjid");
        $project_name = $db->shownamefromidAlt('pname', 'prj_project', "id=$data->project_id");

        // Fetch history
        $qry_history = mysqli_query($con, "SELECT * FROM `project_cr_limit_history` WHERE `ref_id` = '$cr_limit_id'"); ?>
        <div class="panel panel-default" style="margin-bottom: 8px;">
            <div class="panel-body" style="padding:16px 0px 0px 0px !important">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 pb-1">
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="project_name">Project Name</label>
                            <input type="text" id="project_name" name="project_name" class="form-control" value="<?php echo $project_name; ?>" readonly>
                        </div>
                    </div>
                    <!-- <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="project_name">Sub-Project Name</label>
                            <input type="text" id="Suproject_name" name="Suproject_name" class="form-control" value="<?php echo $subprjname; ?>" readonly>
                        </div>
                    </div> -->

                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="prj_val">Project Value</label>
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                <input type="text" id="prj_val" name="prj_val" class="form-control" value="<?php echo $data->Orginal_value; ?>" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="credit_prcnt">Credit Percentage</label>
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa-solid fa-percent"></i></span>
                                <input type="text" id="credit_prcnt" name="credit_prcnt" class="form-control" value="<?php echo $data->credit_prcnt; ?>%" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="credit_amount">Credit Limit Amount</label>
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                <input type="text" id="credit_amount" name="credit_amount" class="form-control" value="<?php echo $data->credit_amount; ?>" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="stdate">From Date</label>
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                <input type="text" id="stdate" name="stdate" class="form-control" value="<?php echo date('d-m-Y', strtotime($data->form_date)); ?>" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="endate">To Date (Expiry Date)</label>
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                <input type="text" id="endate" name="endate" class="form-control" value="<?php echo date('d-m-Y', strtotime($data->exp_date)); ?>" readonly>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="panel panel-default" style="margin-bottom: 8px;">
            <div class="panel-head  clearfix  bg-dark">
                <h5 class=" fw-bolder ml-1">Action History</h5>
            </div>
            <div class="panel-body p-2">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0 table-responsive" style="max-height: 187px; overflow-y: auto;">
                    <table id="approvalHistoryTable" class="table table-bordered">
                        <thead style="background-color:#eeeeee; position: sticky; top: 0; z-index: 1;">
                            <tr>
                                <th class="text-center">Sl. No</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Message</th>
                                <th class="text-center">Remark</th>
                                <th class="text-center">Approved By</th>
                                <th class="text-center">Approved Date</th>
                                <th class="text-center">IP Address</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1;
                            while ($history = mysqli_fetch_object($qry_history)) {

                                $approve_by = $history->approve_by;
                                $fullanme = $db->shownamefromidAlt('fullname', 'mstr_emp', "id=$approve_by");
                                $status = $history->status;
                                if ($status == 1) {
                                    $messg = "Finally Approved";
                                    $color = "Green";
                                } else if ($status == 0) {
                                    $messg =  "Pending";
                                    $color = "#ffb019";
                                } else if ($status == 6) {
                                    $messg = "Rejected";
                                    $color = "darkred";
                                } else if ($status == 4) {
                                    $messg = "Hold";
                                    $color = "#fb506e";
                                } else {
                                    $messg = "passed";
                                    $color = "darkblue";
                                }
                            ?>
                                <tr>
                                    <td class="text-center"><?php echo $i; ?></td>
                                    <td class="text-center" style="color:<?php echo $color; ?>"><b><i><?php echo $messg; ?></i></b></td>
                                    <td class="text-center"><?php echo $history->msg; ?></td>
                                    <td class="text-center"><?php echo $history->remark; ?></td>
                                    <td class="text-center"><?php echo $fullanme; ?></td>
                                    <td class="text-center"><?php echo date('d-m-Y', strtotime($history->approve_date)); ?></td>
                                    <td class="text-center"><?php echo $history->appv_ip; ?></td>
                                </tr>
                            <?php $i++;
                            } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php
    }
} else if ($action == 'sprjDtlsview') {
    if (isset($_POST['pageType']) && $_POST['pageType'] != '') {
        $editpageId = mysqli_real_escape_string($con, $_POST['pageType']);
        $extraCondition  = "  ";
    } else {
        $extraCondition = '';
    }

    $prjnm = $_POST['variable1'];
    $subPrj = $_POST['variable2'];

    $totInprcesAmntSubprjwise = $db->formatIndianCurrencySP($_POST['variable3'], '1');
    $totPenPayreqSubprjWise = $db->formatIndianCurrencySP($_POST['variable4'], '1');
    $totPenPayAsignSubprjWise = $db->formatIndianCurrencySP($_POST['variable5'], '1');
    $totPenBankImpSubprjWise = $db->formatIndianCurrencySP($_POST['variable6'], '1');

    $pname = mysqli_query($con, "SELECT pname FROM prj_project WHERE id = '$prjnm'");
    $re = mysqli_fetch_object($pname);
    $pname = $re->pname;
    $spname = mysqli_query($con, "SELECT spname FROM prj_subproject WHERE id = '$subPrj'");
    $re2 = mysqli_fetch_object($spname);
    $spname = $re2->spname;
    ?>
    <style>
        /* Define the step-in animation */
        @keyframes stepIn {
            from {
                transform: translateY(-30px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        /* Animation class */
        .step-in {
            animation: stepIn 0.5s ease-out forwards;
        }

        /* Delay each row */
        .step-in:nth-of-type(1) {
            animation-delay: 0.1s;
        }

        .step-in:nth-of-type(2) {
            animation-delay: 0.2s;
        }

        .step-in:nth-of-type(3) {
            animation-delay: 0.3s;
        }

        .step-in:nth-of-type(4) {
            animation-delay: 0.4s;
        }

        .step-in:nth-of-type(5) {
            animation-delay: 0.5s;
        }

        /* Add more nth-of-type if you have more rows */
    </style>
    <div class="panel panel-info m-1">
        <div class="panel-heading p-1">
            <div class="row">
                <div class="col-md-12 m-0">
                    <table class="table m-0">
                        <tr class="text-center">
                            <td colspan="2">
                                <label class="text-danger"> Total Blocked Amount Project Basis</label>
                            </td>
                        </tr>
                        <tr style="color:black">
                            <td>
                                <strong>Project Name:- <?php echo $pname; ?></strong><br>
                                <!-- <strong>Sub-Project Name:- <?php //echo $spname; 
                                                                ?></strong> <br> -->
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        <div class="panel-body p-0" id="showledgerstmtdiv">
            <table class="table table-hover table-bordered" id="example62" style="margin-bottom: 0px;" width="100%">
                <thead class="43">

                    <tr onclick="DetailsViewofThis('Pending Payment Requests', 'PR0243-SP')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer;">
                        <th class="text-center"> 1 </th>
                        <th> Total Pending Payment Request </th>
                        <th style="text-align: right;"><?php echo $totPenPayreqSubprjWise ?></th>
                    </tr>
                    
                    <tr onclick="DetailsViewofThis('Pending Banking Import', 'PBNK-SP')" class="tot" data-toggle="modal" data-target="#myModal69" style="cursor: pointer;">
                        <th class="text-center"> 2 </th>
                        <th>Total Request Amount pending for Banking Import or  Initial Assignment</th>
                        <th style="text-align: right;"><?php echo $totPenBankImpSubprjWise ?></th>
                    </tr>

                    <tr onclick="DetailsViewofThis('Pending Assignment', 'PA01-SP')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer;">
                        <th class="text-center"> 3 </th>
                        <th>Total Pending Amount For Final Approval (Final Assignment)</th>
                        <th style="text-align: right;"><?php echo $totPenPayAsignSubprjWise ?></th>
                    </tr>


                    <tr class="tot" style="background-color: #f0f8ff !important; cursor: pointer">
                        <th class="text-right text-danger" colspan="2">Grand Total In-process Amount </th>
                        <th class="text-danger text-right"><?php echo $totInprcesAmntSubprjwise ?></th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
    <script>
        $(document).ready(function() {
            // On click of the .tot row
            $('.tot').on('click', function() {
                // Add the step-in class to all rows in the thead except the tot row
                $('thead.43 tr:not(.tot)').each(function(index) {
                    $(this).css('animation-delay', (index + 1) * 0.1 + 's').addClass('step-in');
                });

                // Optionally, remove the step-in class after animation ends
                setTimeout(function() {
                    $('thead.43 tr').removeClass('step-in').css('animation-delay', '');
                }, 1000); // Duration should match the total animation time
            });
        });
    </script>
<?php
} else if ($action == 'sprjDRCRDtlsview') {
    if (isset($_POST['pageType']) && $_POST['pageType'] != '') {
        $editpageId = mysqli_real_escape_string($con, $_POST['pageType']);
        $extraCondition  = "  ";
    } else {
        $extraCondition = '';
    }

    $prjnm = $_POST['variable1'];
    $subPrj = $_POST['variable2'] ?? '';
    $sprjOveralCollection = $_POST['variable3'];
    $sprjDRCRbalance = $_POST['variable4'];
    $sprjOveralPaidAmount = $_POST['variable5'];

    $pname = mysqli_query($con, "SELECT pname FROM prj_project WHERE id = '$prjnm'");
    $re = mysqli_fetch_object($pname);
    $pname = $re->pname;
    $spname = mysqli_query($con, "SELECT spname FROM prj_subproject WHERE id = '$subPrj'");
    $re2 = mysqli_fetch_object($spname);
    $spname = $re2->spname; ?>
    <style>
        /* Define the step-in animation */
        @keyframes stepIn {
            from {
                transform: translateY(-30px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        /* Animation class */
        .step-in {
            animation: stepIn 0.5s ease-out forwards;
        }

        /* Delay each row */
        .step-in:nth-of-type(1) {
            animation-delay: 0.1s;
        }

        .step-in:nth-of-type(2) {
            animation-delay: 0.2s;
        }

        .step-in:nth-of-type(3) {
            animation-delay: 0.3s;
        }

        .step-in:nth-of-type(4) {
            animation-delay: 0.4s;
        }

        .step-in:nth-of-type(5) {
            animation-delay: 0.5s;
        }

        /* Add more nth-of-type if you have more rows */
    </style>
    <div class="panel panel-info m-1">
        <div class="panel-heading p-1">
            <div class="row">
                <div class="col-md-12 m-0">
                    <table class="table m-0">
                        <tr style="color:black">
                            <td>
                                <strong>Project Name:- <?php echo $pname; ?></strong><br>
                                <!-- <strong>Sub-Project Name:- <?php //echo $spname; 
                                                                ?></strong> -->
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        <div class="panel-body p-0" id="showledgerstmtdiv">
            <table class="table table-hover table-bordered" id="example022" style="margin-bottom: 0px;" width="100%">
                <thead class="43">
                    <tr onclick="extractDetails('sprjOveralPaidAmount', 'getSubdetails')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer">
                        <td class="text-center">1</td>
                        <td>Total Payment Paid Amount (Dr)</td>
                        <td style="text-align: right; color: black;">
                            <?php echo $db->formatIndianCurrencySP($sprjOveralPaidAmount, '1'); ?>
                        </td>

                    </tr>
                    <tr onclick="extractDetails('sprjOveralCollection', 'getSubdetails')" data-toggle="modal" data-target="#myModal69" style="cursor: pointer">
                        <td class="text-center">2</td>
                        <td>Total Income Balance from Collection (Cr)</td>
                        <td style="text-align: right; color: black;">
                            <?php echo $db->formatIndianCurrencySP($sprjOveralCollection, '1'); ?>
                        </td>

                    </tr>
                    <tr class="tot" style="background-color: #f0f8ff !important; cursor: pointer">
                        <td colspan="2" class="tot text-right" style="cursor: pointer;">Overall Balance <?Php echo $sprjDRCRbalance >= 0 ? '(Cr)' : '(Dr)'; ?></td>
                        <td style="text-align: right; font-weight: bold; color: <?php echo $sprjDRCRbalance >= 0 ? 'green' : 'red'; ?>">
                            <?php echo $db->formatIndianCurrencySP($sprjDRCRbalance, '1'); ?>
                        </td>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
    <script>
        $(document).ready(function() {
            // On click of the .tot row
            $('.tot').on('click', function() {
                // Add the step-in class to all rows in the thead except the tot row
                $('thead.43 tr:not(.tot)').each(function(index) {
                    $(this).css('animation-delay', (index + 1) * 0.1 + 's').addClass('step-in');
                });

                // Optionally, remove the step-in class after animation ends
                setTimeout(function() {
                    $('thead.43 tr').removeClass('step-in').css('animation-delay', '');
                }, 1000); // Duration should match the total animation time
            });
        });
    </script>
<?php
} else if ($action == 'getSubdetails') { // Complet Done
    if (isset($_POST['pageType']) && $_POST['pageType'] != '') {
        $editpageId = mysqli_real_escape_string($con, $_POST['pageType']);
        $extraCondition  = "  ";
    } else {
        $extraCondition = '';
    }

    $prjnm = $_POST['variable1'];
    $subPrj = $_POST['variable2'] ?? '';
    $subdtlstype = $_POST['variable3'];

    $pname = mysqli_query($con, "SELECT pname FROM prj_project WHERE id = '$prjnm'");
    $re = mysqli_fetch_object($pname);
    $pname = $re->pname;

    // $spname = mysqli_query($con, "SELECT spname FROM prj_subproject WHERE id = '$subPrj'");
    // $re2 = mysqli_fetch_object($spname);
    // $spname = $re2->spname;

    $dateFormat = $db->shownamefromidAlt("value", "site_setting_tbl", "code='df'"); ?>
    <div class="panel panel-info m-1">
        <div class="panel-heading p-1">
            <div class="row">
                <div class="col-md-12 m-0">
                    <table class="table m-0">
                        <tr style="color:black">
                            <td>
                                <strong>Project Name:- <?php echo $pname; ?></strong><br>
                                <!-- <strong>Sub-Project Name:- <?php //echo $spname; 
                                                                ?></strong> -->
                            </td>
                            <td>
                                <div class="list_icon text-right mr-1">
                                    <a class="btn btn-social-icon" onclick="ExcelDownlod_getSubdetails('<?php echo $subdtlstype; ?>',<?php echo $prjnm; ?>,<?php //echo $subPrj; 
                                                                                                                                                            ?>)" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: red;"></i></a>
                                </div>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <style>
            #example962 tr td,
            #example962 tr th {
                vertical-align: middle;
            }

            #example962::-webkit-scrollbar {
                width: 8px;
            }

            #example962::-webkit-scrollbar-thumb {
                background: #89a8a8;
                border-radius: 5px;
            }

            #example962::-webkit-scrollbar-track {
                background: #dadada;
            }

            #example962 tr th {
                background-color: #dad9d1;
            }
        </style>
        <div class="panel-body p-0 table-responsive" id="showledgerstmtdiv" style="max-height: 550px; overflow-y: auto;">
            <?php if ($subdtlstype == 'sprjOveralPaidAmount') { // Total paid Amount Listing Subproject-Wise Filter 
            ?>
                <table class="table table-hover table-bordered" id="example962" style="margin-bottom: 0px;" width="100%">
                    <thead style="position: sticky; top: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th class="text-center" style="vertical-align: middle;width:2%">Sl. No.</th>
                            <th class="text-center" style="vertical-align: middle;width:10%">Request For</th>
                            <th class="text-center" style="vertical-align: middle;width:8%">Request Number</th>
                            <th class="text-center" style="vertical-align: middle;width:8%">PMT Unique No.</th>
                            <th class="text-center" style="vertical-align: middle;width:20%">Payee Name</th>
                            <th class="text-center" style="vertical-align: middle;width:20%">Bank Transaction Ref.</th>
                            <th class="text-center" style="vertical-align: middle;width:12%">Bank Transaction Date</th>
                            <th class="text-center" style="vertical-align: middle;width:20%">Assign Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        function calculateAssignedAmounts($table, $request_for, $paid_amount_column, $adionlCondition, $con)
                        {
                            $sql = "SELECT x.id AS EntId, r.$paid_amount_column AS PaidAmnt, y.preqnum AS PayRequestNum, y.pay_approval_stat, y.trnscto, r.transac_dt AS BankTranscDate, y.pmt_no,r.reference ,y.payee_nm FROM $table x  INNER JOIN fin_payment_entry y ON y.id = x.payent_id  INNER JOIN fin_banking_imports r ON y.bnkimprt_id = r.id  WHERE y.trnscto = '$request_for' AND y.trnsc_type = 'Debit' $adionlCondition  AND y.pay_approval_stat ='2'";

                            $sqAssignEnt = mysqli_query($con, $sql);

                            $assignments = []; // Array to hold assignment data

                            if ($sqAssignEnt) {
                                while ($res = mysqli_fetch_object($sqAssignEnt)) {
                                    $PayAssignAmnt = $res->PaidAmnt;
                                    $assignments[] = [
                                        'PayAssignAmnt' => $PayAssignAmnt,
                                        'PayRequestNum' => $res->PayRequestNum,
                                        'BankTranscDate' => $res->BankTranscDate,
                                        'pmt_no' => $res->pmt_no,
                                        'reference' => $res->reference,
                                        'payee_nm' => $res->payee_nm,
                                    ];
                                }
                            }
                            return $assignments; // Return only assignments
                        }
                        $AssignAllAmountSubprj = 0;
                        $categories = [
                            ['table' => 'fin_payment_entry_vendor', 'request_for' => 'Vendor', 'paid_amount_column' => 'transac_amt', 'condition' => " AND x.prjct_name ='$prjnm'  "], //AND x.subprjct_nm ='$subPrj'
                            ['table' => 'fin_payment_entry_others', 'request_for' => 'Others', 'paid_amount_column' => 'transac_amt', 'condition' => " AND x.prj_name ='$prjnm'  "], //AND x.sprj_name ='$subPrj'
                            ['table' => 'fin_payment_entry_transporter', 'request_for' => 'Transporter', 'paid_amount_column' => 'transac_amt', 'condition' => " AND x.prjctnm ='$prjnm'  "], //AND x.subprjnm ='$subPrj'
                            ['table' => 'fin_payment_entry_supplier', 'request_for' => 'Supplier', 'paid_amount_column' => 'transac_amt', 'condition' => " AND x.prj_name ='$prjnm'  "], //AND x.subprjid ='$subPrj'
                            ['table' => 'fin_payment_entry_rent', 'request_for' => 'Rent', 'paid_amount_column' => 'transac_amt', 'condition' => " AND x.prjct ='$prjnm'  "], //AND x.sub_prj ='$subPrj'
                            ['table' => 'fin_payment_entry_expense', 'request_for' => 'Expense', 'paid_amount_column' => 'transac_amt', 'condition' => " AND x.prjct ='$prjnm' "], //AND x.sub_prjct ='$subPrj'
                        ];

                        $sl = 0;
                        foreach ($categories as $category) {
                            $assignments = calculateAssignedAmounts($category['table'], $category['request_for'], $category['paid_amount_column'], $category['condition'], $con);

                            foreach ($assignments as $assignment) {
                                $sl++;
                                $AssignAllAmountSubprj += $assignment['PayAssignAmnt'];
                                echo '<tr>
                                <td class="text-center">' . $sl . '</td>
                                <td class="text-center">' . $category['request_for'] . '</td>
                                <td class="text-center">' . breakLineWithSpace($assignment['PayRequestNum']) . '</td>
                                <td class="text-center">' . breakLineWithSpaceByCount($assignment['pmt_no'], 15) . '</td>
                                <td class="text-center">' . breakLineWithSpaceByCount($assignment['payee_nm'], 15) . '</td>
                                <td class="text-center">' . breakLineWithSpaceByCount($assignment['reference'], 25) . '</td>
                                <td class="text-center">' . date($dateFormat, strtotime($assignment['BankTranscDate'])) . '</td>
                                <td class="text-right">' . $db->formatIndianCurrencySP($assignment['PayAssignAmnt'], '1') . '</td>
                                </tr>';
                            }
                        }

                        $sqLCEnt = mysqli_query($con, "SELECT x.payent_id, x.lc_id, y.preqnum, y.trnscto, y.pay_approval_stat, z.transac_dt,y.pmt_no,z.reference, x.total_amt,y.payee_nm  FROM fin_payment_entry y  INNER JOIN fin_payment_entry_lc x ON (y.id = x.payent_id)  INNER JOIN fin_banking_imports z ON (z.id = y.bnkimprt_id)  INNER JOIN fin_lcr a ON (y.preqnum = a.lcrno)  INNER JOIN fin_lcr_po_dtls b ON (a.id = b.lcr_id)  INNER JOIN prj_po_order c ON (b.po_no = c.id)  WHERE a.aprv_status = '3' AND y.pay_approval_stat ='2'  AND c.prj_id = '$prjnm'  AND y.trnsc_type ='Debit'"); //AND c.sp_id = '$subPrj'

                        if ($sqLCEnt) {
                            while ($res = mysqli_fetch_object($sqLCEnt)) {
                                $sl++; // Increment serial number for each LC entry
                                $PayAssignAmnt = $res->total_amt;
                                $PayRequestNum = $res->preqnum;
                                $request_for = $res->trnscto; // Assuming this is set correctly
                                $BankTranscDate = $res->transac_dt;
                                $pmt_no = $res->pmt_no;
                                $reference = $res->reference;
                                $payee_nm = $res->payee_nm;

                                echo '<tr>
                                    <td class="text-center">' . $sl . '</td>
                                    <td class="text-center">' . $request_for . '</td>
                                    <td class="text-center">' . breakLineWithSpace($PayRequestNum) . '</td>
                                    <td class="text-center">' . breakLineWithSpaceByCount($pmt_no, 15) . '</td>
                                    <td class="text-center">' . breakLineWithSpaceByCount($payee_nm, 15) . '</td>
                                    <td class="text-center">' . breakLineWithSpaceByCount($reference, 25) . '</td>
                                    <td class="text-center">' . date($dateFormat, strtotime($BankTranscDate)) . '</td>
                                    <td class="text-right">' . $db->formatIndianCurrencySP($PayAssignAmnt, '1') . '</td>
                                    </tr>';

                                // Update the total amount
                                $AssignAllAmountSubprj += $PayAssignAmnt; // If needed
                            }
                        }

                        // Cheque processing Payment Assignment Unable to find (There is no data present in table and no column referent present for filter sub-project wise & project wise)
                        ?>
                    </tbody>
                    <tfoot style="position: sticky; bottom: 0; z-index: 1; background: #fff;">
                        <tr>
                            <th colspan="6" class="text-right" style="font-weight:bold;">Grand Total</th>
                            <th colspan="2" class="text-right" style="font-weight:bold;"><?php echo $db->formatIndianCurrencySP($AssignAllAmountSubprj, '1'); ?></th>
                        </tr>
                    </tfoot>
                </table>
            <?php
            } else if ($subdtlstype == 'sprjOveralCollection') { // Total Received Amount listing Subproject-Wise Filter (Collection) 
            ?>
                <table class="table table-hover table-bordered" id="example962" style="margin-bottom: 0px;" width="100%">
                    <thead style="position: sticky; top: 0; z-index: 2; background: #fff;">
                        <tr>
                            <th class="text-center">Sl. No.</th>
                            <th class="text-center">Organisation </th>
                            <th class="text-center">EI Invoice No. </th>
                            <th class="text-center">EI Invoice Date</th>
                            <th class="text-center">Billing From</th>
                            <th class="text-center">Collection Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Grand total variables
                        $grandTotalCollection = 0;
                        $sl = 0;
                        $sqlcolldf = mysqli_query($con, "SELECT a.id,a.project_id,a.sp_id,a.client_id,a.org_id,a.billing_from,a.EI_inv_no,a.EI_invoice_date,a.tot_EI_amnt FROM `prj_billprint_ei` a  WHERE a.EI_inv_no != '' AND a.approve_status = '7' AND a.billprint_type !='1'  AND a.project_id = '$prjnm'"); //AND a.sp_id = '$subPrj'
                        if (mysqli_num_rows($sqlcolldf) > 0) {
                            while ($result24 = mysqli_fetch_assoc($sqlcolldf)) {
                                $sl++;
                                $org_id = $result24['org_id'];
                                $orgname = $db->shownamefromidAlt('organisation', 'prj_organisation', "id=$org_id");
                                $EI_inv_no = $result24['EI_inv_no'];
                                $EI_invoice_date = $result24['EI_invoice_date'];
                                $billing_from = $result24['billing_from'];
                                $billing_from = $db->shownamefromidAlt('sname', 'prj_state', "id=$billing_from");
                                $coll_amount = $result24['tot_EI_amnt'];
                                $grandTotalCollection += $coll_amount; ?>
                                <tr>
                                    <td class="text-center"><?php echo $sl; ?></td>
                                    <td class="text-center"><?php echo $orgname; ?></td>
                                    <td class="text-center"><?php echo $EI_inv_no; ?></td>
                                    <td class="text-center"><?php echo $EI_invoice_date; ?></td>
                                    <td class="text-center"><?php echo $billing_from; ?></td>
                                    <td class="text-right"><?php echo $db->formatIndianCurrencySP($coll_amount, '1'); ?></td>
                                </tr>
                        <?php
                            }
                        } else {
                            echo "<tr><td colspan='6' align='center'>No Record found </td><tr>";
                        } ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="5" class="text-right" style="font-weight:bold;">Grand Total</th>
                            <th class="text-right" style="font-weight:bold;"><?php echo $db->formatIndianCurrencySP($grandTotalCollection, '1'); ?></th>
                        </tr>
                    </tfoot>
                </table>
            <?php
            } ?>
        </div>
    </div>
<?php
}

?>