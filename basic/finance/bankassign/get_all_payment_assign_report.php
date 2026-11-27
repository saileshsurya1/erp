<?php
require_once('../../config.php');
include('../../approvalmatrixfunction.php');
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

?>
<?php
function getDtls($con, $scrchfld, $table, $where)
{
    $returnfld = "Not Available";
    // echo "select $scrchfld from $table where $where";
    
    $sqlqry = mysqli_query($con, "select $scrchfld from $table where $where") or die(mysqli_error($con));
    if ($sqlqry && mysqli_num_rows($sqlqry) > 0) {
        $fetchs = mysqli_fetch_object($sqlqry);
        if (!empty($fetchs->$scrchfld)) {
            $returnfld = $fetchs->$scrchfld;
        }
    }
    return $returnfld;
}
if (session_id() == "") {
    session_start();
}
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

function showValue($value)
{
    return (!empty($value)) ? $value : "Not Available";
}
$query = $_POST['query'];


$resultQuery = "SELECT 
                    A.*,
                    org.organisation,
                    emp.fullname,
                    prj.pname,
                    sub.spname
                    FROM (
                        SELECT 
                            pr_num AS request_no, 
                            payreq_dt AS request_date,
                            request_for,
                            project_id AS prj_id,
                            sub_prj AS subprj_id, 
                            organisation_id AS org_id, 
                            pay_request_id As pay_request_id, 
                            payreq_by_id AS payreqby_id,
                            payreq_amt AS req_amount,
                            order_num AS order_number
                        FROM fin_all_pay_request
                        WHERE request_for!='Operator' AND request_for!='Rent'
                        UNION ALL 
                        SELECT 
                            x.rqstno AS request_no, 
                            x.rqst_date AS request_date, 
                            x.rqstfor AS request_for, 
                            x.projectid AS prj_id, 
                            x.subprojectid AS subprj_id,  
                            y.orgid AS org_id, 
                            x.pay_request_id AS pay_request_id, 
                            y.enteredby AS payreqby_id,
                            x.rqst_amount AS req_amount,
                            NULL AS order_number
                        FROM prj_optr_payrqst x
                        LEFT JOIN prj_optr_master y ON x.operatorid = y.operatorid 
                        UNION ALL 
                        SELECT 
                            x.rnt_rqst_num AS request_no, 
                            y.payreq_dt AS request_date, 
                            y.request_for AS request_for, 
                            x.p_id AS prj_id, 
                            x.sp_id AS subprj_id,  
                            y.organisation_id AS org_id, 
                            x.payreq_id AS pay_request_id, 
                            y.payreq_by_id AS payreqby_id,
                            x.rate AS req_amount,
                            NULL AS order_number
                        FROM fin_payment_request_rent_details x
                        LEFT JOIN fin_all_pay_request y ON x.payreq_id = y.id 
                        UNION ALL 
                        SELECT 
                            req_no AS request_no, 
                            DATE(req_time) AS request_date, 
                            'Expense' AS request_for, 
                            project_id AS prj_id, 
                            sub_project_id AS subprj_id,  
                            prj_org_id AS org_id, 
                            id AS pay_request_id, 
                            req_by AS payreqby_id,
                            total_amount AS req_amount,
                            NULL AS order_number
                        FROM exp_payment_request
                        UNION ALL
                        SELECT
                            lcd_uniqueId AS request_no,
                            DATE(lc_dt) AS request_date,
                            'LC_Processing' AS request_for,
                            prj_id AS prj_id,
                            subprj_id AS subprj_id,
                            org_id AS org_id,
                            id AS pay_request_id,
                            created_by AS payreqby_id,
                            lc_amnt AS req_amount,
                            NULL AS order_number
                        FROM fin_lc_discunt
                        UNION ALL
                        SELECT
                            x.req_id AS request_no,
                            y.created_on AS request_date,
                            'Arrear_Assignment' AS request_for,
                            y.prj_name AS prj_id,
                            y.sprj_name AS subprj_id,
                            y.org_nm AS org_id,
                            y.id AS pay_request_id,
                            y.created_by AS payreqby_id,
                            x.net_pay AS req_amount,
                            NULL AS order_number
                        FROM hr_employee_salary_arrear_report x
                        RIGHT JOIN hr_employee_salary_arrear_processing y
                        ON y.id = x.unique_id
                        UNION ALL
                        SELECT
                            af_req_id AS request_no,
                            created_on AS request_date,
                            'Asset Finance' AS request_for,
                            NULL AS prj_id,
                            NULL AS subprj_id,
                            org_id AS org_id,
                            id AS pay_request_id,
                            NULL AS payreqby_id,
                            afl_amount AS req_amount,
                            NULL AS order_number
                        FROM hr_assetfinance_request
                        UNION ALL
                        SELECT
                            discount_req_no AS request_no,
                            created_on AS request_date,
                            'Bill_Discounting' AS request_for,
                            prj_id AS prj_id,
                            subprj_id AS subprj_id,
                            organ_id AS org_id,
                            id AS pay_request_id,
                            created_by AS payreqby_id,
                            request_amount AS req_amount,
                            NULL AS order_number
                        FROM fin_rxil_discounting
                        UNION ALL
                        SELECT
                            x.request_num AS request_no,
                            x.created_at AS request_date,
                            'Bank Transfer' AS request_for,
                            y.prjId AS prj_id,
                            y.subprjId AS subprj_id,
                            y.org_id AS org_id,
                            x.id AS pay_request_id,
                            x.created_by AS payreqby_id,
                            x.transfer_amt  AS req_amount,
                            NULL AS order_number
                        FROM internal_fund_transfer x
                        LEFT JOIN internal_fund_transfer_details y
                        ON x.id = y.parent_id
                        WHERE y.type = 'FROM'
                        UNION ALL
                        SELECT
                            req_no AS request_no,
                            created_on AS request_date,
                            'Bonus' AS request_for,
                            NULL AS prj_id,
                            NULL AS subprj_id,
                            org_id AS org_id,
                            id AS pay_request_id,
                            created_by AS payreqby_id,
                            bonus_amount AS req_amount,
                            NULL AS order_number
                        FROM hr_bonus_request
                        UNION ALL
                        SELECT
                            CAST(chq_request_number AS CHAR) AS request_no,
                            entrydate AS request_date,
                            'Cheque' AS request_for,
                            prj_id AS prj_id,
                            subprj_id AS subprj_id,
                            organisation AS org_id,
                            id AS pay_request_id,
                            created_by AS payreqby_id,
                            chqrqamnt AS req_amount,
                            NULL AS order_number
                        FROM chqissueentry
                        UNION ALL
                        SELECT
                            dd_no AS request_no,
                            dd_date AS request_date,
                            'DD' AS request_for,
                            NULL AS prj_id,
                            NULL AS subprj_id,
                            orgns_dd AS org_id,
                            id AS pay_request_id,
                            created_by AS payreqby_id,
                            dd_amt AS req_amount,
                            NULL AS order_number
                        FROM fin_ddtls
                        UNION ALL
                        SELECT
                            fd_no AS request_no,
                            fd_date AS request_date,
                            'FD' AS request_for,
                            NULL AS prj_id,
                            NULL AS subprj_id,
                            orgnist AS org_id,
                            id AS pay_request_id,
                            created_by AS payreqby_id,
                            fd_amt AS req_amount,
                            NULL AS order_number
                        FROM fin_fddtls
                        UNION ALL
                        SELECT
                            req_id AS request_no,
                            created_on AS request_date,
                            'Loan Advance' AS request_for,
                            NULL AS prj_id,
                            NULL AS subprj_id,
                            org_id AS org_id,
                            id AS pay_request_id,
                            NULL AS payreqby_id,
                            l_amount AS req_amount,
                            NULL AS order_number
                        FROM hr_advanceloan_request
                        UNION ALL
                        SELECT
                            reffno AS request_no,
                            createdon AS request_date,
                            'Loan Assignment' AS request_for,
                            prj_id AS prj_id,
                            subprj_id AS subprj_id,
                            orgid AS org_id,
                            id AS pay_request_id,
                            userid AS payreqby_id,
                            loanamnt AS req_amount,
                            NULL AS order_number
                        FROM fin_loan_master
                        UNION ALL
                        SELECT
                            CAST(unique_id AS CHAR) AS request_no,    
                            created_on AS request_date,
                            'Patty_Cash' AS request_for,
                            prj_id AS prj_id,
                            subprj_id AS subprj_id,
                            org_id AS org_id,
                            id AS pay_request_id,
                            created_by AS payreqby_id,
                            req_amount AS req_amount,
                            NULL AS order_number
                        FROM fin_patty_cash_request
                        UNION ALL
                        SELECT
                            early_sal_req_id AS request_no,
                            created_on AS request_date,
                            'Salary Advance' AS request_for,
                            prj_id AS prj_id,
                            subj_id AS subprj_id,
                            org_id AS org_id,
                            id AS pay_request_id,
                            NULL AS payreqby_id,
                            esal_amount AS req_amount,
                            NULL AS order_number
                        FROM hr_earlysalary_request
                        -- UNION ALL
                        -- SELECT
                        --     x.req_id AS request_no,
                        --     y.created_on AS request_date,
                        --     'Salary Processing' AS request_for,
                        --     x.prj_id AS prj_id,
                        --     x.subprj_id AS subprj_id,
                        --     x.org_nm AS org_id,
                        --     y.id AS pay_request_id,
                        --     NULL AS payreqby_id,
                        --     x.net_pay AS req_amount,
                        --     NULL AS order_number
                        -- FROM hr_employee_salary_report x 
                        -- LEFT JOIN hr_employee_salary_processing y
                        -- ON y.id = x.unique_id
                        UNION ALL
                        SELECT
                            x.req_id AS request_no,
                            y.created_on AS request_date,

                            CASE
                                WHEN fpe.trnscto = 'HR' THEN 'HR'
                                ELSE 'Salary Processing'
                            END AS request_for,

                            x.prj_id AS prj_id,
                            x.subprj_id AS subprj_id,
                            x.org_nm AS org_id,
                            y.id AS pay_request_id,
                            y.created_by AS payreqby_id,
                            x.net_pay AS req_amount,
                            NULL AS order_number

                        FROM hr_employee_salary_report x

                        LEFT JOIN hr_employee_salary_processing y
                            ON y.id = x.unique_id

                        LEFT JOIN fin_payment_entry fpe
                            ON fpe.preqnum = SUBSTRING_INDEX(x.req_id, '_', 1)
                        UNION ALL
                        SELECT
                            settlement_unique_id AS request_no,
                            created_on AS request_date,
                            'FNF' AS request_for,
                            project_id AS prj_id,
                            subproject_id AS subprj_id,
                            organization_id AS org_id,
                            id AS pay_request_id,
                            created_by AS payreqby_id,
                            final_amount AS req_amount,
                            NULL AS order_number
                        FROM hr_fnf_settlements

                        ) AS A 
                    LEFT JOIN prj_organisation org
                    ON org.id=A.org_id

                    LEFT JOIN mstr_emp emp
                    ON emp.id=A.payreqby_id

                    LEFT JOIN prj_project prj
                    ON prj.id=A.prj_id

                    LEFT JOIN prj_subproject sub
                    ON sub.id=A.subprj_id
                    WHERE 1=1 
                    $query";

$pageName = $_POST['pageName'];
$_SESSION['maxRow'] = $limit;
$_SESSION['pgNum'] = $page;
$filter_query = $resultQuery . ' LIMIT ' . $start . ', ' . $limit . '';
$statement = mysqli_query($con, $resultQuery);
//$statement->execute(); 
$total_data = mysqli_num_rows($statement);
$filterstatement = mysqli_query($con, $filter_query);
//$statement->execute();
$total_filter_data = mysqli_num_rows($filterstatement);
$output = "";
$output1 = "";
if ($pageName == "allassignedreport") {
    if ($total_data > 0) {
        $i = $start + 1;
        $payment_mode ="";
        while ($result = mysqli_fetch_object($filterstatement)) {
            $payment_mode      = '';
            $statement_id      = '';
            $upload_dt         = '';
            $imported_by       = '';
            $assigned_by       = '';
            $last_stapp_date   = '';
            $transac_amount    = '';
            $paid_amount       = '';
            $assignPonm        = '';
            $ordernumber       = '';
            $trnsc_type        = '';
            $upload_by         = '';
            $status            = '';
            $color             = '';
            $detailsColor      = '';
            $f_app_date        = '';
            $last_stapp_date   = '';
            $$chq_book_number   = '';
            $$chqNumb   = '';

            $trnscto = $result->request_for;

            
            $request_date = $result->request_date;
            $request_for = $result->request_for;
            $request_no = $result->request_no;
            $pay_request_id = $result->pay_request_id;
            $req_amount = $result->req_amount;
            $clean_preqnum = preg_replace('/_.+$/', '', $request_no);

            $req_by_user = $result->fullname ?? "Not Available";
            $org_name = $result->organisation ?? "Not Available";
            $req_pjname = $result->pname ?? "Not Available";
            $req_sbprjname = $result->spname ?? "Not Available";
            $transac_amount = getDtls($con, 'transac_amt', 'fin_banking_imports', "pr_num='$clean_preqnum'");
            $order_number = $result->order_number ?? "Not Available";

           $assignQuery = mysqli_query($con, "
                SELECT
                    (
                        SELECT COUNT(*)
                        FROM fin_payment_entry
                        WHERE preqnum = '$clean_preqnum'
                    ) AS unassigned,

                    (
                        SELECT COUNT(*)
                        FROM fin_payment_entry
                        WHERE pay_approval_stat = '1'
                        AND preqnum = '$clean_preqnum'
                    ) AS finalassigned,

                    (
                        SELECT COUNT(*)
                        FROM fin_payment_entry
                        WHERE pay_approval_stat = '2'
                        AND preqnum = '$clean_preqnum'
                    ) AS fullyassigned
            ");

            $assignData = mysqli_fetch_object($assignQuery);

            $unassignedCount = $assignData->unassigned;
            $finalassignedCount = $assignData->finalassigned;
            $fullyassignedCount = $assignData->fullyassigned;

            // Assign Status
            if ($unassignedCount == 0) {
                $assign_status = 'Unassigned / Initial';
                $color = 'color: red';
            } elseif ($finalassignedCount > 0) {
                $assign_status = 'Partially Assigned';
                $color = 'color: blue';
            } elseif ($fullyassignedCount > 0) {
                $assign_status = 'Fully Assigned';
                $color = 'color: green';
            } else {
                $assign_status = 'Unassigned / Initial';
                $color = 'color: red';
            }


            if($assign_status=='Unassigned / Initial'){
                $qry = mysqli_query($con, "SELECT employees FROM fin_payment_access WHERE payment = 'initial payment assign' AND type = '0'");
                $resultqry = mysqli_fetch_object($qry);

                $initial_approver = $resultqry->employees;
                $str = str_replace(' ', '', $initial_approver);
                $array = explode(',', $str);
                $inAppID = array_map('trim', $array);
                $ids = implode(',', array_map('intval', $inAppID));

                $approverNames = [];
                if (!empty($ids)) {
                    $empQry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id IN ($ids) ORDER BY FIELD(id, $ids)");
                    while ($emp = mysqli_fetch_object($empQry)) {
                        $approverNames[] = $emp->fullname;
                    }
                }
                $assigned_by = implode(',', $approverNames);
            }

            

            if($trnscto=="Cheque"){
                $chq_book_number = getDtls($con, 'chq_book_number', 'chqissueentry', "id='$pay_request_id'");
                $chqNumb = getDtls($con, 'no_ofchq', 'chq_bkno_list', "id='$chq_book_number'");
                $chqpayent_id = getDtls($con, 'payent_id', 'fin_payment_entry_chq', "req_no='$request_no' AND chqno='$pay_request_id'");
                $request_no = $request_no."<br>(".$chqNumb.")";
                $whereCondition = "fpe.id = '$chqpayent_id'";
            }else{
                $whereCondition = "fpe.preqnum = '$clean_preqnum'";
            }

            $finpayentry = mysqli_query($con, "SELECT
                    fpe.id,
                    fpe.pmt_no,
                    fpe.payment_mode,
                    fpe.trnsc_type,
                    fpe.statement_id,
                    fpe.frst_apprv,
                    fpe.pay_approval_stat,
                    fpe.sec_apprv_date,
                    fpe.confirmation_status,
                    fpe.confirmation_stage,
                    
                    fsp.upload_dt,
                    fsp.upload_by,

                    uploademp.fullname AS imported_by,
                    assignemp.fullname AS assigned_by,

                    MAX(bram.created_on) AS last_approved_date

                FROM fin_payment_entry fpe

                LEFT JOIN fin_statement_preview fsp
                    ON fsp.id = fpe.statement_id

                LEFT JOIN mstr_emp uploademp
                    ON uploademp.id = fsp.upload_by

                LEFT JOIN mstr_emp assignemp
                    ON assignemp.id = fpe.frst_apprv

                LEFT JOIN bnkimp_req_aprvl_msg bram
                    ON bram.request_id = fpe.statement_id
                    AND bram.req_status = '1'

                WHERE $whereCondition
                AND fpe.trnscto = '$trnscto'
                AND fpe.pay_approval_stat IN ('1','2')

                GROUP BY fpe.id
                LIMIT 1");
            $numrows_finpay = mysqli_num_rows($finpayentry);
            if($numrows_finpay > 0){
                $finpay_result = mysqli_fetch_object($finpayentry);
                $payment_mode = $finpay_result->payment_mode;
                $trnsc_type = $finpay_result->trnsc_type;
                $statement_id = $finpay_result->statement_id;
                $upload_dt = $finpay_result->upload_dt;
                $upload_by = $finpay_result->upload_by;
                // $Uupload_byName = getDtls($con, 'fullname', 'mstr_emp', "id='$upload_by'");

                $imported_by  = $finpay_result->imported_by ?? 'Not Available';
                

                $last_stapp_date = !empty($finpay_result->last_approved_date)
                    ? date("d-m-Y", strtotime($finpay_result->last_approved_date))
                    : 'History Not Recorded';
                if ($finpay_result->pay_approval_stat == '2') {
                    $f_app_date = (!empty($finpay_result->sec_apprv_date) &&  ($finpay_result->sec_apprv_date != '0000-00-00 00:00:00')) ? date("d-m-Y", strtotime($finpay_result->sec_apprv_date)) : 'Not Available';
                }else{
                    $f_app_date = 'Not Approved Yet';
                }
                $stat = $finpay_result->confirmation_status;
                // if ($stat == '0') {
                //     if($finpay_result->pay_approval_stat == '2'){
                //     $status = 'Approved';
                //     // $color = 'color: green';
                //     }else{
                //     $status = 'Request Raised';
                //     // $color = 'color: Orange';
                //     } 
                // } elseif ($stat != '1') {
                //     $status = getstatus($con, 'payment_assign_cnfm_htry', 'parent_id', $finpay_result->id, 'stage_remark', 'status');
                //     // $color = 'color: Red';
                // } elseif ($stat == '1') {
                //     $status = 'Approved';
                //     // $color = 'color: green';
                // }
                if($assign_status=='Partially Assigned'){
                    $empid = $_SESSION['ERP_SESS_ID'];
                    $url = "finance/bankassign/confirmation_approval.php";
                    $menuid = getMenuById($con, $url);
                    $deptid = getdeptid($con, $empid);
                    $stage_no = $finpay_result->confirmation_stage;
                    $prjid = '';
                    $sprjid = '';
                    $request_amount = '';
                    $dtlstable = "payment_assign_cnfm_htry"; // history table name
                    $dtlsrefidcol = "parent_id"; // history table foreign key
                    $getfield_id = "stat_msg_by"; // history table approval id store feild
                    $dtlsstatuscol = "status"; // history table approval status
                    $tblid = "id"; // primary key of main table
                    $refid = $finpay_result->id;
                    $stageColumnHistory = "aprvstg";
                    $org_id = '';
                    if ($stat == 0 || $stat == 2) {
                        $assigned_by =  payliststatuswith($con, $menuid, $stage_no, $stat, $prjid, $sprjid, $deptid, $request_amount, $empid, $dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory, $org_id);
                    } else {
                        $assigned_by = statuswithother($con, 'payment_assign_cnfm_htry', 'parent_id', $finpay_result->id, $stat, 'stat_msg_by');
                    }
                }elseif($assign_status=='Fully Assigned'){
                    // $assigned_by  = $finpay_result->assigned_by ?? 'Not Available';
                    $pmt_no = $finpay_result->pmt_no ? $finpay_result->pmt_no : "Not Given";
                    if (($payment_mode == "Online" || $payment_mode == "online") && ($trnsc_type=='Credit' || $trnsc_type=='credit')){
                        $stmt_map_id = getDtls($con, 'id', 'fin_coll_stmt_map', "txn_id='$pmt_no'");
                        if(!empty($stmt_map_id)){
                            $entry_coll_id = getDtls($con, 'id', 'fin_payment_entry_collection', "payent_id='$finpay_result->id'");
                            if(!empty($entry_coll_id)){
                                $approve_res  = mysqli_fetch_object(mysqli_query($con, "SELECT approve_by FROM fin_coll_stmt_map_hstry WHERE parent_id='$stmt_map_id' AND hstry_status='1' ORDER BY id DESC LIMIT 1"));
                                $approve_by_id = $approve_res->approve_by;
                                $assigned_by = getDtls($con, 'fullname', 'mstr_emp', "id='$approve_by_id'");
                            }
                        }
                    }
                    else if ($payment_mode == "Online" || $payment_mode == "online" || $trnsc_type=='Debit' || $trnsc_type=='debit') {
                    $assigned_by = 'Babita Singh';
                    } else if ($payment_mode == "offline" || $payment_mode == "Offline") {
                    // $approval = 'Babaji Gouda';
                    $assigned_by = statuswithother($con, 'payment_assign_cnfm_htry', 'parent_id', $finpay_result->id, $stat, 'stat_msg_by');
                    } else {
                    $assigned_by = 'Not Available';
                    }
                }

            }

            $assigned_by = preg_replace('/\s*,\s*/', ', ', $assigned_by);


            switch ($trnscto) {
                case "Supplier":
                        $splrqr = mysqli_query($con, "SELECT y.supplier_name, x.po_num FROM fin_payment_request_supplier x  LEFT JOIN prj_supplier y ON x.splrnm = y.id   WHERE x.payreq_id = '{$pay_request_id}'");
                        $fthsplr = mysqli_fetch_object($splrqr);
                        $payment_to = $fthsplr->supplier_name ?? "Not Available";

                        $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT paid_amount, ponum as assignPonm FROM fin_payment_entry_supplier WHERE pay_rqst_id = '{$pay_request_id}'"));
                        
                        $assignPonm    = $get_paid_amount->assignPonm ?? "Not Available";
                        $paid_amount = number_format($get_paid_amount->paid_amount,2) ?? "Not Available";
                        // $ordernumber = "PO Num : {$fthsplr->po_num}";
                    break;

                case "Transporter":
                    $fthtrns = mysqli_fetch_object(mysqli_query($con, "SELECT prj.transport_name
                    FROM fin_payment_request_transporter trns
                    LEFT JOIN prj_transport prj ON trns.trnsprtnm = prj.id  
                    WHERE trns.payreq_id = '{$pay_request_id}'"));

                    $payment_to = $fthtrns->transport_name ?? 'Not Available';
                    // $payment_to = getDtls($con, 'transport_name', 'prj_transport', "id ='$fthtrns->trnsprtnm'") ?: 'Not Available';
                    
                    $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT x.paidamnt, x.ponum as assignPonm
                    FROM fin_payment_entry_transporter x 
                    WHERE x.pay_rqst_id = '{$pay_request_id}'"));

                    if ($get_paid_amount) {
                        $assignPonm = $get_paid_amount->assignPonm ?? 'Not Available';
                        $paid_amount = $get_paid_amount->paidamnt ?? 'Not Available';
                    }
                    // $ordernumber = 'Not Available';
                    
                    break;

                case "Vendor":
                    $vnqr = mysqli_query($con, "SELECT z.vendor_name
                    FROM fin_payment_request_vendor x 
                    LEFT JOIN prj_vendor z ON x.vendornm = z.id 
                    WHERE x.payreq_id = '{$pay_request_id}'");

                    $fthvndrs = mysqli_fetch_object($vnqr);

                    // Assignment Details Query
                    $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT paid_amnt, jobodr_num as assignPonm
                    FROM fin_payment_entry_vendor 
                    WHERE pay_rqst_id = '{$pay_request_id}'"));

                    if ($get_paid_amount) {
                        $assignPonm = $get_paid_amount->assignPonm ?? $assignPonm;
                        $paid_amount = $get_paid_amount->paid_amnt ?? 'Not Available';
                    }

                    $payment_to = $fthvndrs->vendor_name ?? 'Not Available';
                    // $ordernumber = 'Not Available';
                    break;

                case "Withdraw":
                    $WithdrawQuery = mysqli_query($con, "SELECT drwrnm 
                    FROM fin_payment_request_withdraw 
                    WHERE payreq_id = '{$pay_request_id}'");
                    $fthwithDrw = mysqli_fetch_object($WithdrawQuery);

                    $with_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT paid_wd_amt, NULL as assignPonm FROM fin_payment_entry_owner_withdraw WHERE pay_rqst_id = '{$pay_request_id}'"));

                    if ($with_paid_amount) {
                        $paid_amount = $with_paid_amount->paid_wd_amt ?? 'Not Available';
                        $assignPonm = $with_paid_amount->assignPonm ?? 'Not Available';
                    }
                    $payment_to = $fthwithDrw->drwrnm ?? $payment_to;
                    // $ordernumber = 'Not Available';
                    break;

                case "Collection":
                    $fthcln = mysqli_fetch_object(mysqli_query($con, "SELECT y.companynm 
                    FROM fin_payment_request_collection x 
                    LEFT JOIN fin_customers y ON x.client_nm = y.id 
                    WHERE x.payreq_id = '{$pay_request_id}'"));

                    $Col_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT x.paid_col_amt, NULL as assignPonm FROM fin_payment_entry_collection x  WHERE x.pay_rqst_id = '{$pay_request_id}'"));
                    if ($Col_paid_amount) {
                        $paid_amount = $Col_paid_amount->paid_col_amt ?? 'Not Available';
                        $assignPonm = $Col_paid_amount->assignPonm ?? 'Not Available';
                    }

                    $payment_to = $fthcln->companynm ?? $payment_to;
                    // $ordernumber = 'Not Available';
                    break;

                case "GST":
                    $gstqr = mysqli_query($con, "SELECT gstin 
                    FROM fin_payment_request_gst  
                    WHERE payreq_id = '{$pay_request_id}'");
                    $fthgst = mysqli_fetch_object($gstqr);
                    $payment_to = $fthgst->gstin ?? 'Not Available';

                    $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT paid_gst_amt, gstnum as assignPonm FROM fin_payment_entry_gst  WHERE pay_rqst_id = '{$pay_request_id}'"));

                    if ($get_paid_amount) {
                        $paid_amount = $get_paid_amount->paid_gst_amt ?? 'Not Available';
                        $assignPonm = $get_paid_amount->assignPonm ?? 'Not Available';
                    }
                    // $ordernumber = 'Not Available';
                    break;

                case "Others":
                    $fthothr = mysqli_fetch_object(mysqli_query($con, "SELECT x.prtclr, x.othrhead
                    FROM fin_payment_request_others x 
                    WHERE x.payreq_id = '$pay_request_id'"));
                    $request_for = 'Others';
                    if (!empty($fthothr) && !empty($fthothr->prtclr) && $fthothr->prtclr != 0) {
                        $res = mysqli_fetch_object(mysqli_query($con, "SELECT subtypenm, lnkwith, col_nm FROM fin_grouping_subtype WHERE id = '{$fthothr->othrhead}'"));
                        if ($res) {
                            if($res->lnkwith=="Indivisual"){
                                $payment_to = $res->subtypenm ?? $payment_to;
                            }else{
                                $gtprtclr = mysqli_fetch_object(mysqli_query($con, "SELECT {$res->col_nm} FROM {$res->lnkwith} WHERE id = '{$fthothr->prtclr}'"));
                                if ($gtprtclr) {
                                    $payment_to = $gtprtclr->{$res->col_nm} ?? 'Not Available';
                                }
                            }
                            
                        }
                    }

                    $with_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT x.paid_othr_amt, NULL as assignPonm FROM fin_payment_entry_others x  WHERE x.pay_rqst_id = '{$pay_request_id}'"));

                    if ($with_paid_amount) {
                        $paid_amount = $with_paid_amount->paid_othr_amt ?? 'Not Available';
                        $assignPonm = $with_paid_amount->assignPonm ?? 'Not Available';
                    }
                    // $ordernumber = 'Not Available';
                    break;

                case "Operator":
                    // fixed SQL parentheses error and query
                    $oprqr = mysqli_query($con, "SELECT y.operatorname 
                    FROM prj_optr_payrqst x  
                    LEFT JOIN prj_optr_master y ON x.operatorid = y.operatorid 
                    WHERE x.pay_request_id = '{$pay_request_id}'");
                    $fthoprqr = mysqli_fetch_object($oprqr);

                    $payment_to = $fthoprqr->operatorname ?? 'Not Available';

                    $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT amountpaid, NULL as assignPonm
                    FROM fin_payment_entry_operator   
                    WHERE pay_request_id = '{$pay_request_id}'"));

                    if ($get_paid_amount) {
                        $paid_amount = $get_paid_amount->amountpaid ?? 'Not Available';
                        $assignPonm = $get_paid_amount->assignPonm ?? 'Not Available';
                    }
                    // $ordernumber = 'Not Available';
                    break;

                case "Rent":
                    $rentqr = mysqli_query($con, "SELECT y.companynm 
                    FROM fin_payment_request_rent_details x 
                    LEFT JOIN prj_creditor y ON x.client = y.id  
                    WHERE x.payreq_id = '{$pay_request_id}'");
                    $fthrnt = mysqli_fetch_object($rentqr);

                    $payment_to = $fthrnt->companynm ?? 'Not Available';

                    $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT paid_rent_amt, rnt_code as assignPonm
                    FROM fin_payment_entry_rent 
                    WHERE pay_rqst_id = '{$pay_request_id}'"));

                    if ($get_paid_amount) {
                        $paid_amount = $get_paid_amount->paid_rent_amt ?? 'Not Available';
                        $assignPonm = $get_paid_amount->assignPonm ?? 'Not Available';
                    }
                    // $ordernumber = 'Not Available';
                    break;
                

                case "LC_Processing":
                    $fthlcprocess = mysqli_fetch_object(mysqli_query($con, "SELECT su.supplier_name, su.id 
                    FROM fin_lc_discunt lcp
                    LEFT JOIN prj_supplier su ON lcp.suplr_id = su.id 
                    WHERE lcp.lcd_uniqueId = '$clean_preqnum'"));
                    $payment_to = $fthlcprocess->supplier_name ?? "Not Available";
                    $lc_id = $fthlcprocess->id;

                    $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT transc_amt, NULL as assignPonm FROM fin_payment_entry_lc WHERE pay_rqst_id = '{$lc_id}'"));
                    $paid_amount = isset($get_paid_amount->transc_amt) ? number_format($get_paid_amount->transc_amt, 2) : "Not Available";
                    $assignPonm = $get_paid_amount->assignPonm ?? "Not Available";
                    $ordernumber = "Not Available";
                    break;

                case "Expense":
                    $fthexp = mysqli_fetch_object(mysqli_query($con, "SELECT  m.fullname, x.id 
                    FROM `exp_payment_request` x
                    LEFT JOIN mstr_emp m ON (m.id = x.req_for) 
                    WHERE req_no = '$clean_preqnum'"));
                    $payment_to = $fthexp->fullname ?? "Not Available";
                    $req_id = $fthexp->id ?? $req_id;

                    $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT paid_exp_amt, NULL as assignPonm FROM fin_payment_entry_expense  WHERE pay_rqst_id = '{$req_id}'"));
                    if ($get_paid_amount) {
                        $paid_amount = $get_paid_amount->paid_exp_amt ??  "Not Available";
                        $assignPonm = $get_paid_amount->assignPonm ?? "Not Available";
                    }
                    $ordernumber = 'Not Available';
                        
                    break;

                case "Arrear_Assignment":
                    $ftharrear = mysqli_fetch_object(mysqli_query($con, "SELECT  emp_id FROM hr_employee_salary_arrear_report har  WHERE req_id = '$clean_preqnum'"));

                    $payment_to = getDtls($con, 'fullname', 'mstr_emp', "id='$ftharrear->emp_id'") ?? "Not Available";

                    $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT net_arr_pay, NULL as assignPonm FROM fin_payment_entry_arrear WHERE reqst_no = '{$clean_preqnum}'"));
                    if ($get_paid_amount) {
                        $paid_amount = $get_paid_amount->net_arr_pay ??  "Not Available";
                        $assignPonm = $get_paid_amount->assignPonm ?? "Not Available";
                    }
                    $ordernumber = 'Not Available';
                    break;
                
                case "Asset Finance":
                    $fthassfin = mysqli_fetch_object(mysqli_query($con, "SELECT y.fullname FROM hr_assetfinance_request x LEFT JOIN mstr_emp y ON x.name_id = y.id WHERE (x.astfinl_id = '$clean_preqnum' OR x.af_req_id = '$clean_preqnum')"));

                    $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT afl_amount, NULL as assignPonm FROM fin_payment_entry_asset_fin   WHERE af_req_id = '{$clean_preqnum}'"));
                    if ($get_paid_amount) {
                        $paid_amount = $get_paid_amount->afl_amount ?? "Not Available";
                        $assignPonm = $get_paid_amount->assignPonm ?? "Not Available";
                    }
                    // $payment_to = getDtls($con, 'fullname', 'mstr_emp', "id='$fthassfin->name_id'") ?? "Not Available";
                    $payment_to = $fthassfin->fullname ?? "Not Available";

                    $ordernumber = 'Not Available';
                    $req_pjname  = 'Not Available';
                    $req_sbprjname = 'Not Available';
                    break;

                case "Bill_Discounting":
                    $fthbldis = mysqli_fetch_object(mysqli_query($con, "SELECT frd.id, me.fullname FROM fin_rxil_discounting frd LEFT JOIN mstr_emp me ON me.id = frd.finacer_id WHERE frd.discount_req_no = '$clean_preqnum'"));

                    $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT x.total_amount, d.inv_no as assignPonm FROM fin_payment_entry_rxil x LEFT JOIN fin_payment_entry_rxil_dtls d ON (d.payEntRxil_id=x.id) WHERE x.pay_rqst_id  = '{$fthbldis->id}' AND x.req_no='$clean_preqnum'"));
                    if ($get_paid_amount) {
                        $paid_amount = $get_paid_amount->total_amount ?? $paid_amount;
                        $assignPonm = $get_paid_amount->assignPonm ?? "Not Available";
                    }

                    $payment_to = $fthbldis->fullname ?? "Not Available";
                    $ordernumber = 'Not Available';
                    
                    break;

                case "Bank Transfer":
                    $fthbnktr  = mysqli_fetch_object(mysqli_query($con, "SELECT bnk.accnm, bnk.accntnum FROM internal_fund_transfer_details fnbnktr  INNER JOIN  fin_bankaccount bnk ON bnk.id=fnbnktr.acc_name_id WHERE fnbnktr.parent_id = '$pay_request_id' AND `type`='TO'"));
                    if($fthbnktr->accnm && $fthbnktr->accntnum){
                        $payment_to = $fthbnktr->accnm . '(' . $fthbnktr->accntnum . ')';
                    } else {
                        $payment_to = 'Not Available';
                    }

                    $fthbnktr_paid = mysqli_fetch_object(mysqli_query($con, "SELECT paid_amnt FROM fin_payment_entry_bank_trans WHERE req_num_id = '$pay_request_id'"));
                    $paid_amount = $fthbnktr_paid->paid_amnt;

                   
                    $ordernumber = 'Not Available';
                    break;
                
                case "Bonus":
                    $fthbonus = mysqli_fetch_object(mysqli_query($con, "SELECT hbr.b_id, me.fullname FROM hr_bonus_request hbr LEFT JOIN mstr_emp me ON me.id = hbr.b_id WHERE hbr.req_no = '$clean_preqnum'"));
                    $req_pjname  = 'Not Available';
                    $req_sbprjname = 'Not Available';
                    $ordernumber = 'Not Available';
                    $payment_to = $fthbonus->fullname ?? "Not Available";

                    $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT totl_bonus_paid_amount, NULL as assignPonm FROM fin_payment_entry_bonus WHERE bonus_req_id = '{$clean_preqnum}'"));

                    if ($get_paid_amount) {
                        $paid_amount = $get_paid_amount->totl_bonus_paid_amount ?? "Not Available";
                        $assignPonm = $get_paid_amount->assignPonm ?? "Not Available";
                    }

                    break;
                
                case "Cheque":
                    $fthchq = mysqli_fetch_object(mysqli_query($con, "SELECT prps_typ, party_other_nm, party_rl_nm FROM chqissueentry   WHERE chq_request_number= '{$clean_preqnum}'"));

                    if (!empty($fthchq)) {
                        if (($fthchq->prps_typ ?? '') == '0') {
                            $suplrnm = $fthchq->party_other_nm ?? '';
                        } else {
                            $res = mysqli_query($con, "SELECT id, `supplier_name` FROM prj_supplier WHERE `status`='1' and `id`='" . ($fthchq->party_rl_nm ?? 0) . "'");
                            $fthsplr = mysqli_fetch_object($res);
                            $suplrnm = $fthsplr->supplier_name ?? '';
                        }  
                    }
                    $payment_to = $suplrnm ?? "Not Available";

                    $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT paid_amnt, NULL as assignPonm FROM fin_payment_entry_chq  WHERE req_no = '$clean_preqnum'"));

                    if ($get_paid_amount) {
                        $paid_amount = $get_paid_amount->paid_amnt ?? "Not Available";
                        $assignPonm = $get_paid_amount->assignPonm ?? "Not Available";
                    }
                    
                    $ordernumber = 'Not Available';
                    break;

                case "Loan Advance":
                    $fthloadv = mysqli_fetch_object(mysqli_query($con, " SELECT me.fullname FROM hr_advanceloan_request halr LEFT JOIN mstr_emp me ON me.id = halr.fullname_id WHERE halr.req_id = '$clean_preqnum'"));

                    $req_by = 'Not Available';
                    $payment_to = $fthloadv->fullname ?? "Not Available";
                    

                    $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT SUM(l_amount) AS tot_amt FROM fin_payment_entry_loan_adv WHERE req_id = '{$clean_preqnum}'"));
                    if ($get_paid_amount) {
                        $assignPonm = 'Not Available';
                        $paid_amount = $get_paid_amount->tot_amt ?? "Not Available";
                    }
                    $ordernumber = 'Not Available';
                    break;
                
                case "Loan Assignment":
                    $fthloanassn = mysqli_fetch_object(mysqli_query($con, "SELECT loan_accntno,id FROM fin_loan_master WHERE reffno = '$clean_preqnum'"));

                    $payment_to = $fthloanassn->loan_accntno ?? 'Not Available';

                    $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT SUM(cash_amt) as tot_amt FROM fin_payment_entry_term_loan_oth WHERE loan_id = '{$clean_preqnum}'"));
                    if ($get_paid_amount) {
                        $assignPonm = 'Not Available';
                        $paid_amount = $get_paid_amount->tot_amt ?? "Not Available";
                    }
                    $ordernumber = 'Not Available';
                    break;

                case "Patty_Cash":
                    $fthpatty_cash = mysqli_fetch_object(mysqli_query($con, "SELECT x.payment_creditor, x.head
                    FROM fin_patty_cash_request x 
                    WHERE x.unique_id = '$clean_preqnum'"));

                    if (!empty($fthpatty_cash) && !empty($fthpatty_cash->head) && $fthpatty_cash->head != 0) {
                        $res = mysqli_fetch_object(mysqli_query($con, "SELECT subtypenm, lnkwith, col_nm FROM fin_grouping_subtype WHERE id = '{$fthpatty_cash->head}'"));
                        if ($res) {
                            if($res->lnkwith=="Indivisual"){
                                $payment_to = $res->subtypenm ?? $payment_to;
                            }else{
                                $gtprtclr = mysqli_fetch_object(mysqli_query($con, "SELECT {$res->col_nm} FROM {$res->lnkwith} WHERE id = '{$fthpatty_cash->payment_creditor}'"));
                                if ($gtprtclr) {
                                    $payment_to = $gtprtclr->{$res->col_nm} ?? 'Not Available';
                                }
                            }
                            
                        }
                    }
                    $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT total_requested_amount, NULL as assignPonm  FROM fin_payment_entry_patty_cash  WHERE patty_pr_num = '{$clean_preqnum}'"));

                    if ($get_paid_amount) {
                        $paid_amount = $get_paid_amount->total_requested_amount ?? "Not Available";
                        $assignPonm = $get_paid_amount->assignPonm ?? "Not Available";
                    }
                    $ordernumber = 'Not Available';
                    break;

                case "Salary Advance":
                    $fthsaladv = mysqli_fetch_object(mysqli_query($con, "SELECT
                                    esr.id,
                                    emp.fullname AS payment_to,
                                    req.fullname AS req_by_user
                                FROM hr_earlysalary_request esr
                                LEFT JOIN hr_earlysalary_history esh
                                    ON esh.earlysalary_id = esr.id
                                LEFT JOIN mstr_emp emp
                                    ON emp.id = esr.fullname_id
                                LEFT JOIN mstr_emp req
                                    ON req.id = esh.created_by
                                WHERE esr.early_sal_req_id = '$clean_preqnum'"));
                    // $fthsaladv = mysqli_fetch_object(mysqli_query($con, "SELECT x.id, x.fullname_id, y.created_by FROM hr_earlysalary_request x LEFT JOIN hr_earlysalary_history y ON y.earlysalary_id = x.id WHERE x.early_sal_req_id = '{$clean_preqnum}'"));

                    $req_by_user = $fthsaladv->req_by_user ?? "Not Available";
                    $payment_to = $fthsaladv->payment_to ?? "Not Available";

                    $get_paid_amount = mysqli_fetch_object(mysqli_query($con, "SELECT SUM(amount_paid) AS tot_amt FROM fin_payment_entry_sal_adv WHERE early_sal_req_id = '{$fthsaladv->id}'"));
                    $paid_amount = $get_paid_amount->tot_amt ?? $paid_amount;
                    $ordernumber = 'Not Available';
                    break;

                case "Salary Processing":
                case "HR":
                    $salaryProcessingQuery = "SELECT
                                                hsp.created_on,
                                                me.fullname,
                                                fps.sp_amount
                                            FROM hr_employee_salary_report hsr
                                            LEFT JOIN hr_employee_salary_processing hsp
                                                ON hsp.id = hsr.unique_id
                                            LEFT JOIN mstr_emp me
                                                ON me.id = hsr.emp_id
                                            LEFT JOIN fin_payment_entry_sal_pro fps
                                                ON fps.sp_req_id = hsr.req_id
                                            WHERE hsr.req_id = '$clean_preqnum'
                                            LIMIT 1";

                    $salaryProcessingDetails = mysqli_fetch_object(mysqli_query($con, $salaryProcessingQuery));

                    $request_date = !empty($salaryProcessingDetails->created_on)
                        ? date("d-m-Y", strtotime($salaryProcessingDetails->created_on))
                        : 'Not Available';

                    $payment_to  = $salaryProcessingDetails->fullname ?? 'Not Available';
                    $paid_amount = $salaryProcessingDetails->sp_amount ?? 'Not Available';

                    $assignPonm  = 'Not Available';
                    $ordernumber = 'Not Available';
                    
                    break;
                
                case "DD":
                    $ddquery = "SELECT
                                    dd.benfry_dd,
                                    pedd.paid_amnt,
                                    NULL AS assignPonm
                                FROM fin_ddtls dd
                                LEFT JOIN fin_payment_entry_dd pedd
                                    ON pedd.ddno = dd.id
                                WHERE dd.id = '$pay_request_id'
                                LIMIT 1";

                    $ddresult = mysqli_fetch_object(mysqli_query($con, $ddquery));

                    $payment_to = $ddresult->benfry_dd ?? 'Not Available';
                    $paid_amount = $ddresult->paid_amnt ?? 'Not Available';
                    $assignPonm  = $ddresult->assignPonm ?? 'Not Available';
                    $ordernumber = 'Not Available';
                    break;

                case "FD":
                    $fdquery = "SELECT
                                    fd.fd_banknm,
                                    fd.accntno,
                                    pefd.paid_amnt,
                                    NULL AS assignPonm
                                FROM fin_fddtls fd
                                LEFT JOIN fin_payment_entry_fd pefd
                                    ON pefd.fdno = fd.id
                                WHERE fd.id = '$pay_request_id'
                                LIMIT 1";

                    $fdresult = mysqli_fetch_object(mysqli_query($con, $fdquery));
                    $payment_to = isset($fdresult->fd_banknm)
                        ? $fdresult->fd_banknm . '(' . ($fdresult->accntno ?? '') . ')'
                        : 'Not Available';

                    $paid_amount = $fdresult->paid_amnt ?? $paid_amount;
                    $assignPonm  = $fdresult->assignPonm ?? $assignPonm;
                    $ordernumber = 'Not Available';
                    break;

                case "FNF":
                    $fdquery = "SELECT
                                    me.fullname,
                                    pefnf.total_requested_amount,
                                    NULL AS assignPonm
                                FROM hr_fnf_settlements fnf
                                LEFT JOIN fin_payment_entry_fnf pefnf
                                    ON pefnf.fnf_settlement_id = fnf.id
                                LEFT JOIN mstr_emp me
                                            ON me.id = fnf.emp_id
                                WHERE fnf.id = '$pay_request_id'
                                LIMIT 1";

                    $fdresult = mysqli_fetch_object(mysqli_query($con, $fdquery));
                    $payment_to = isset($fdresult->fullname)
                        ? $fdresult->fullname
                        : 'Not Available';

                    $paid_amount = $fdresult->total_requested_amount ?? $paid_amount;
                    $assignPonm  = $fdresult->assignPonm ?? $assignPonm;
                    $ordernumber = 'Not Available';
                    break;

                    default:
                    $payment_to = "Not Available";
                    $paid_amount = "Not Available";
                    $ordernumber = "Not Available";
                break;
            }

            // <td >'. showValue($order_number) .'</td>
            // <td style="'. $color .'">'.showValue($status).'</td>
            // <td style="'.$color.'" class="approver-column">'. showValue($assigned_by) .'</td>
            $output .= '<tr class="text-center">';
            $output .= '<td>' . $i .'</td>';
            $output .= '<td >' . showValue($org_name) . '</td>
                        <td>' . showValue($request_for) . '</td>
                        <td>' . date('d-m-Y', strtotime($request_date)) . '</td>
                        <td >' . showValue($request_no) . '</td>
                        <td class="approver-column">' . showValue($req_by_user) . '</td>
                        <td class="approver-column">' . showValue($payment_to) . '</td>
                        <td >' . showValue(number_format($req_amount,2)) . '</td>
                        <td >'. showValue($trnsc_type) .'</td>
                        <td >'. showValue($payment_mode) .'</td>
                        <td >'. showValue($transac_amount) .'</td>
                        <td >'. showValue($paid_amount) .'</td>
                        <td style="'.$color.'">'. showValue($assign_status) .'</td>';
            $output .= '<td style="'.$color.'" class="approver-column">'. showValue($assigned_by) .'</td>
                        <td>'.showValue($f_app_date).'</td>
                        <td class="approver-columnss">' . showValue($req_pjname) . '</td>
                        <td class="approver-column">' . showValue($req_sbprjname) . '</td>
                        <td >'. showValue($upload_dt) .'</td>
                        <td class="approver-column">'. showValue($imported_by) .'</td>
                        <td >'. showValue($last_stapp_date) .'</td>
                        
                        ';
                        
            $output .= '</tr>';
            $i++;
        }
    } else {
        $noRes = "No Records Found";
        $output .= '<tr>';
        $output .= '<td class="text-center" colspan="9">' . $noRes . '</td>
   
         </tr>';
    }
}
//Pagination 
$end = $limit * $page;
$string = "Showing " . $start . " to " . $end . " of " . $total_data . " entries";
$output1 .= '
   <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">' . $string . '</div>
   <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
      <div class="pagination-container">
         <nav>
            <ul class="pagination">';
$total_links = ceil($total_data / $limit);
$previous_link = '';
$next_link = '';
$page_link = '';
if ($total_links > 4) {
    if ($page < 5) {
        for ($count = 1; $count <= 5; $count++) {
            $page_array[] = $count;
        }
        $page_array[] = '...';
        $page_array[] = $total_links;
    } else {
        $end_limit = $total_links - 5;
        if ($page > $end_limit) {
            $page_array[] = 1;
            $page_array[] = '...';
            for ($count = $end_limit; $count <= $total_links; $count++) {
                $page_array[] = $count;
            }
        } else {
            $page_array[] = 1;
            $page_array[] = '...';
            for ($count = $page - 1; $count <= $page + 1; $count++) {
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
for ($count = 0; $count < count($page_array ?? []); $count++) {
    if ($page == $page_array[$count]) {
        $page_link .= '
         <li class="page-item active">
         <a class="page-link" href="#" data-page="' . $page_array[$count] . '">' . $page_array[$count] . ' <span class="sr-only">(current)</span></a>
         </li>
         ';
        $previous_id = $page_array[$count] - 1;
        if ($previous_id > 0) {
            $previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $previous_id . '" onClick="navPage(' . $previous_id . ')">Previous</a></li>';
        } else {
            $previous_link = '
            <li class="page-item disabled">
               <a class="page-link" href="#">Previous</a>
            </li>
            ';
        }
        $next_id = $page_array[$count] + 1;
        if ($next_id >= $total_links) {
            $next_link = '
            <li class="page-item disabled">
               <a class="page-link" href="#">Next</a>
            </li>
               ';
        } else {
            $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $next_id . '" onClick="navPage(' . $next_id . ')">Next</a></li>';
        }
    } else {
        if ($page_array[$count] == '...') {
            $page_link .= '
            <li class="page-item disabled">
               <a class="page-link" href="#">...</a>
            </li>
            ';
        } else {
            $page_link .= '
            <li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ')">' . $page_array[$count] . '</a></li>
            ';
        }
    }
}
$output1 .= $previous_link . $page_link . $next_link;
$output1 .= '</ul>
         </nav>
      </div>
   </div>';
$response["tbl"] = $output;

//If any page you don't want to show pagination
if ($pageName == "") {
    $response["pgHtml"] = '';
} else {
    $response["pgHtml"] = $output1;
}
echo json_encode($response);
?>
