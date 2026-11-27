<?php
    //========= Get Total Paid amount 
    
    function getTotalPaidAmount($con, $prj_id){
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
    
        $totalPaid = (float) ($row->total_paid ?? 0);
        
        return $totalPaid;
    }
    
    //========= Get Total Inprocess amount 
    
    function getTotalInprocessAmount($con, $prj_id){
        $get_total_paid = "SELECT SUM(paid_amount) AS total_inProcessAmnt FROM ( SELECT COALESCE(SUM(x.paid_amnt),0) AS paid_amount FROM fin_payment_entry_fd x JOIN fin_fddtls y ON x.fdno = y.id JOIN fin_payment_entry pay ON x.payent_id = pay.id WHERE pay.pay_approval_stat NOT IN ('3','6','2') AND x.prj_name = ?
        UNION ALL
        SELECT COALESCE(SUM(x.totl_bonus_paid_amount),0) FROM fin_payment_entry_bonus x JOIN hr_bonus_emp_list y ON x.bonus_req_id = y.emp_sl_id JOIN fin_payment_entry pay ON x.payent_id = pay.id WHERE pay.pay_approval_stat NOT IN ('3','6','2') AND x.prjId = ?
        UNION ALL 
        SELECT COALESCE(SUM(x.paid_amnt),0) FROM fin_payment_entry_chq x JOIN chqissueentry y ON x.chqno = y.id JOIN fin_payment_entry pay ON x.payent_id = pay.id WHERE pay.pay_approval_stat NOT IN ('3','6','2') AND y.prj_id = ?
        UNION ALL
        SELECT COALESCE(SUM(x.paid_amnt),0) FROM fin_payment_entry_dd x JOIN fin_payment_entry pay ON x.payent_id = pay.id WHERE pay.pay_approval_stat NOT IN ('3','6','2') AND x.prj_id = ?
        UNION ALL
        SELECT COALESCE(SUM(x.total_amnt),0) FROM fin_payment_entry_expense x JOIN fin_payment_entry pay ON x.payent_id = pay.id WHERE pay.pay_approval_stat NOT IN ('3','6','2') AND x.prjct = ?
        UNION ALL
        SELECT COALESCE(SUM(x.total_amt),0) FROM fin_payment_entry_lc x JOIN fin_payment_entry pay ON x.payent_id = pay.id WHERE pay.pay_approval_stat NOT IN ('3','6','2') AND x.prj_id = ?
        UNION ALL
        SELECT COALESCE(SUM(x.amountpaid),0) FROM fin_payment_entry_operator x JOIN fin_payment_entry pay ON x.fin_pay_entry_id = pay.id WHERE pay.pay_approval_stat NOT IN ('3','6','2') AND x.project_id = ?
        UNION ALL
        SELECT COALESCE(SUM(x.paid_othr_amt),0) FROM fin_payment_entry_others x JOIN fin_payment_entry pay ON x.payent_id = pay.id WHERE pay.pay_approval_stat NOT IN ('3','6','2') AND x.prj_name = ? 
        UNION ALL
        SELECT COALESCE(SUM(x.`total_requested_amount`),0) FROM `fin_payment_entry_patty_cash` x JOIN `fin_payment_entry` pay ON x.`parent_id` = pay.`id` WHERE pay.`pay_approval_stat` NOT IN ('3','6','2') AND x.`prj_id` = ?
        UNION ALL
        SELECT COALESCE(SUM(x.`paid_rent_amt`),0) FROM `fin_payment_entry_rent` x JOIN `fin_payment_entry` pay ON x.`payent_id` = pay.`id` WHERE pay.`pay_approval_stat`='2' AND x.`prjct` = ?
        UNION ALL
        SELECT COALESCE(SUM(x.`total_amount`),0) FROM `fin_payment_entry_rxil` x JOIN `fin_payment_entry` pay ON x.`payent_id` = pay.`id` WHERE pay.`pay_approval_stat` NOT IN ('3','6','2') AND x.`prj_id` = ?
        UNION ALL
        SELECT COALESCE(SUM(x.`paid_amount`),0) FROM `fin_payment_entry_supplier` x JOIN `fin_payment_entry` pay ON x.`payent_id` = pay.`id` WHERE pay.`pay_approval_stat`='2' AND x.`prj_name` = ?
        UNION ALL
        SELECT COALESCE(SUM(x.`paidamnt`),0) FROM `fin_payment_entry_transporter` x JOIN `fin_payment_entry` pay ON x.`payent_id` = pay.`id` WHERE pay.`pay_approval_stat` NOT IN ('3','6','2') AND x.`prjctnm`= ?
        UNION ALL
        SELECT COALESCE(SUM(x.`paid_amnt`),0) FROM `fin_payment_entry_vendor` x JOIN `fin_payment_entry` pay ON x.`payent_id` = pay.`id` WHERE pay.`pay_approval_stat` NOT IN ('3','6','2') AND x.`prjct_name`= ?
    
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
    
        //$totalInprocssAmnt = $row->total_inProcessAmnt ?? 0;
        $totalInprocssAmnt = (float) ($row->total_inProcessAmnt ?? 0);
        
        return $totalInprocssAmnt;
    }
?>