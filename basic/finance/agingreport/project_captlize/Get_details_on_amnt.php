<?php
    require_once('../../../config.php');
    require_once('calculation_ajax.php');
    
    $action = $_REQUEST['action'];

if ($action == 'getPrj-Val_Crl') {
    $prj_id          = $_POST['p_id'];
    $prj_creditLimit = $_POST['prj_creditLimit'];

    $get_total_paid = "SELECT SUM(paid_amount) AS total_paid FROM ( SELECT COALESCE(SUM(x.paid_amnt),0) AS paid_amount FROM fin_payment_entry_fd x JOIN fin_fddtls y ON x.fdno = y.id JOIN fin_payment_entry pay ON x.payent_id = pay.id WHERE pay.pay_approval_stat='2' AND x.prj_name = ?
    UNION ALL
    SELECT COALESCE(SUM(x.totl_bonus_paid_amount),0) FROM fin_payment_entry_bonus x JOIN hr_bonus_emp_list y ON x.bonus_req_id = y.emp_sl_id JOIN fin_payment_entry pay ON x.payent_id = pay.id WHERE pay.pay_approval_stat='2' AND x.prjId = ?
    UNION ALL 
    SELECT COALESCE(SUM(x.paid_amnt),0) FROM fin_payment_entry_chq x JOIN chqissueentry y ON x.chqno = y.id JOIN fin_payment_entry pay ON x.payent_id = pay.id WHERE pay.pay_approval_stat='2' AND y.prj_id = ?
    UNION ALL
    SELECT COALESCE(SUM(x.paid_amnt),0) FROM fin_payment_entry_dd x JOIN fin_payment_entry pay ON x.payent_id = pay.id WHERE pay.pay_approval_stat='2' AND x.prj_id = ?
    UNION ALL
    SELECT COALESCE(SUM(x.total_amnt),0) FROM fin_payment_entry_expense x JOIN fin_payment_entry pay ON x.payent_id = pay.id WHERE pay.pay_approval_stat='2' AND x.prjct = ?
    UNION ALL
    SELECT COALESCE(SUM(x.total_amt),0) FROM fin_payment_entry_lc x JOIN fin_payment_entry pay ON x.payent_id = pay.id WHERE pay.pay_approval_stat='2' AND x.prj_id = ?
    UNION ALL
    SELECT COALESCE(SUM(x.amountpaid),0) FROM fin_payment_entry_operator x JOIN fin_payment_entry pay ON x.fin_pay_entry_id = pay.id WHERE pay.pay_approval_stat='2' AND x.project_id = ?
    UNION ALL
    SELECT COALESCE(SUM(x.paid_othr_amt),0) FROM fin_payment_entry_others x JOIN fin_payment_entry pay ON x.payent_id = pay.id WHERE pay.pay_approval_stat='2' AND x.prj_name = ? 
    UNION ALL
    SELECT COALESCE(SUM(x.`total_requested_amount`),0) FROM `fin_payment_entry_patty_cash` x JOIN `fin_payment_entry` pay ON x.`parent_id` = pay.`id` WHERE pay.`pay_approval_stat`='2' AND x.`prj_id` = ?
    UNION ALL
    SELECT COALESCE(SUM(x.`paid_rent_amt`),0) FROM `fin_payment_entry_rent` x JOIN `fin_payment_entry` pay ON x.`payent_id` = pay.`id` WHERE pay.`pay_approval_stat`='2' AND x.`prjct` = ?
    UNION ALL
    SELECT COALESCE(SUM(x.`total_amount`),0) FROM `fin_payment_entry_rxil` x JOIN `fin_payment_entry` pay ON x.`payent_id` = pay.`id` WHERE pay.`pay_approval_stat`='2' AND x.`prj_id` = ?
    UNION ALL
    SELECT COALESCE(SUM(x.`paid_amount`),0) FROM `fin_payment_entry_supplier` x JOIN `fin_payment_entry` pay ON x.`payent_id` = pay.`id` WHERE pay.`pay_approval_stat`='2' AND x.`prj_name` = ?
    UNION ALL
    SELECT COALESCE(SUM(x.`paidamnt`),0) FROM `fin_payment_entry_transporter` x JOIN `fin_payment_entry` pay ON x.`payent_id` = pay.`id` WHERE pay.`pay_approval_stat`='2' AND x.`prjctnm`= ?
    UNION ALL
    SELECT COALESCE(SUM(x.`paid_amnt`),0) FROM `fin_payment_entry_vendor` x JOIN `fin_payment_entry` pay ON x.`payent_id` = pay.`id` WHERE pay.`pay_approval_stat`='2' AND x.`prjct_name`= ?

    ) AS all_paid ";

    $stmt = $con->prepare($get_total_paid);
    $stmt->bind_param(
        "ssssssssssssss",
        $prj_id,$prj_id,$prj_id,$prj_id,$prj_id,$prj_id,$prj_id,
        $prj_id,$prj_id,$prj_id,$prj_id,$prj_id,$prj_id,$prj_id
    );
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_object();

    $totalPaid = $row->total_paid ?? 0;

    //---- Total Collection (Credit)
    $sqlColl = "SELECT COALESCE(SUM(x.`paid_col_amt`),0) AS total_collection  FROM `fin_payment_entry_collection` x JOIN `fin_payment_entry` pay ON x.`payent_id` = pay.`id` WHERE pay.`pay_approval_stat`='2' AND x.`prj_name` = ? ";
    $rowcoll = $con->prepare($sqlColl);
    $rowcoll->bind_param("s",$prj_id);
    $rowcoll->execute();
    $result_col = $rowcoll->get_result();
    $ftch_col   = $result_col->fetch_object();
    
    $totalCollection = $ftch_col->total_collection ?? 0;

    // Balance (Credit - Debit)
    $balance = ($totalPaid-$totalCollection);

    if ($balance == 0) {
        $balance_sw = number_format(0, 2);
    } else {
        //$balance_sw = ($balance > 0) ? number_format($balance, 2) . " CR" : number_format(abs($balance), 2) . " DR"; //--As per Sushant Sir’s instructions, I changed the amount from CR to DR and DR to CR.

        $balance_sw = ($balance > 0) ? number_format($balance, 2) . " DR" : number_format(abs($balance), 2) . " CR";
    }
    
    $total_inprocessAmnt = getTotalInprocessAmount($con, $prj_id);
    
    //--Limit Available = (Total Amount Paid + Total Amount In Process) – (Total Collection + Project Credit Limit)
    $total_limitAvail_Amnt = ($totalPaid + $total_inprocessAmnt) - ($totalCollection + $prj_creditLimit);
    

    echo json_encode([
        "prjWiseDRCRBalance_sw" => $balance_sw,
        "prjWiseDRCRBalance"    => number_format($balance, 2),
        "TotPaidBalance"        => number_format($totalPaid, 2),
        "totalCollAmt"          => number_format($totalCollection, 2),
        "limit_availableAmt"    => number_format($total_limitAvail_Amnt, 2)
    ]);
}

?>