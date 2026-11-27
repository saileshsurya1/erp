<?php
function ledgerBuildPaymentQuery($table, $instrumentNo, $creditto, $masterJoin, $subProjectColumn, $projectCondition, $paymentId, $trnscto)
{
    return "
        SELECT
            {$paymentId} AS payent_id,
            CAST({$subProjectColumn} AS CHAR CHARACTER SET utf8mb4) COLLATE utf8mb4_unicode_ci AS subprj_id,
            CAST({$instrumentNo} AS CHAR CHARACTER SET utf8mb4) COLLATE utf8mb4_unicode_ci AS InstrumentNo,
            CAST({$creditto} AS CHAR CHARACTER SET utf8mb4) COLLATE utf8mb4_unicode_ci AS assignCreto,
            CAST('{$trnscto}' AS CHAR CHARACTER SET utf8mb4) COLLATE utf8mb4_unicode_ci AS tname
        FROM `{$table}` x
        {$masterJoin}
        WHERE {$projectCondition}
    ";
}

function getPrjLedgerRows($con, $prj_id, $fromDate, $toDate)
{
    $prj_id = (int)$prj_id;

    $toExcl = new DateTime($toDate);
    $toExcl->modify('+1 day');
    $fromSql = mysqli_real_escape_string($con, $fromDate);
    $toSql   = $toExcl->format('Y-m-d');

    // [tablename, instrumentNo, creditto, join table, subProjectCol, projectCol, paymentIdCol]
    $defs = [
        // ['fin_payment_entry_asset_fin', 'NULL', 'm.`fullname`', "LEFT JOIN `mstr_emp` m ON x.`name_id` = m.`id`", 'x.`sprj_id`', 'x.`prj_id`', 'x.`payent_id`', 'Asset Finance'],
        ['fin_payment_entry_bank_trans', 'NULL', 'm.`accnm`', "LEFT JOIN `fin_bankaccount` m ON x.`bnkaccnt` = m.`id`", 'x.`sub_project`', 'x.`project`', 'x.`payent_id`', 'Bank Transfer'],
        ['fin_payment_entry_rxil', 'd.`inv_no`', 'm.`fullname`', "LEFT JOIN `mstr_emp` m ON x.`financer_id` = m.`id` LEFT JOIN fin_payment_entry_rxil_dtls d ON d.payEntRxil_id=x.id", 'x.`subprj_id`', 'x.`prj_id`', 'x.`payent_id`', 'Bill_Discounting'],
        ['fin_payment_entry_bonus', 'x.`benif_acc`', 'm.`fullname`', "LEFT JOIN `mstr_emp` m ON x.`benif_acc` = m.`id`", 'x.`subprjId`', 'x.`prjId`', 'x.`payent_id`', 'Bonus'],
        ['fin_payment_entry_chq', 'x.`chqno`', 'm.`reqno`', "LEFT JOIN chqissueentry m ON x.pay_rqst_id = m.reqno", 'x.`subprj_id`', 'x.`prj_id`', 'x.`payent_id`', 'Cheque'],
        ['fin_payment_entry_collection', 'NULL', 'm.`prmcontnm`', "LEFT JOIN fin_customers m ON x.clientnm = m.id", 'x.`subprj_id`', 'x.`prj_id`', 'x.`payent_id`', 'Collection'],
        ['fin_payment_entry_dd', 'm.`dd_no`', 'NULL', "LEFT JOIN fin_ddtls m ON x.ddno = m.id", 'x.`sprj_id`', 'x.`prj_id`', 'x.`payent_id`', 'DD'],
        ['fin_payment_entry_expense', 'x.`exp_for_empcode`', 'm.`fullname`', "LEFT JOIN `mstr_emp` m ON x.`expns_for` = m.`id`", 'x.`sub_prjct`', 'x.`prjct`', 'x.`payent_id`', 'Expense'],
        ['fin_payment_entry_supplier', 'x.`ponum`', 'm.`supplier_name`', "LEFT JOIN `prj_supplier` m ON x.`suplrnm` = m.`id`", 'x.`subprjid`', 'x.`prj_name`', 'x.`payent_id`', 'Supplier'],
        ['fin_payment_entry_fd', 'm.`fd_no`', 'm.fd_banknm', "LEFT JOIN fin_fddtls m ON x.fdno = m.id", 'x.`sprj_name`', 'x.`prj_name`', 'x.`payent_id`', 'FD'],
        ['fin_payment_entry_lc', 'm.`lcnum`', 'm.id', "LEFT JOIN fin_lce m ON x.lc_id = m.id", 'x.`subprj_id`', 'x.`prj_id`', 'x.`payent_id`', 'LC_Processing'],
        ['fin_payment_entry_term_loan_oth', 'NULL', 'NULL', "", 'x.`subprj_id`', 'x.`prj_id`', 'x.`payent_id`', 'Loan Assignment'],
        ['fin_payment_entry_operator', "CONCAT('OPTR', x.operatorid)", 'm.operatorname', "LEFT JOIN prj_optr_master m ON x.operatorid = m.id", 'x.`sub_project_id`', 'x.`project_id`', 'x.`fin_pay_entry_id`', 'Operator'],
        ['fin_payment_entry_others', 'NULL', 'x.payent_id', "", 'x.`sprj_name`', 'x.`prj_name`', 'x.`payent_id`', 'Others'],
        ['fin_payment_entry_patty_cash', 'x.`payment_creditor`', 'm.`fullname`', "LEFT JOIN `mstr_emp` m ON x.`payment_creditor` = m.`id`", 'x.`subprj_id`', 'x.`prj_id`', 'x.`parent_id`', 'Patty_Cash'],
        ['fin_payment_entry_rent', 'x.`rnt_code`', 'm.`companynm`', "LEFT JOIN `prj_creditor` m ON x.`client` = m.`id`", 'x.`sub_prj`', 'x.`prjct`', 'x.`payent_id`', 'Rent'],
        ['fin_payment_entry_dir_cstmr', 'NULL', 'm.`pri_cnt_name`', "LEFT JOIN `tbl_dc_customer` m ON x.`expns_for` = m.`id`", 'x.`sub_prjct`', 'x.`prjct`', 'x.`payent_id`', 'Direct_Customer'],
        ['fin_payment_entry_transporter', 'x.ponum', 'm.`transport_name`', "LEFT JOIN `prj_transport` m ON x.`trnsprtrnm` = m.`id`", 'x.`subprjnm`', 'x.`prjctnm`', 'x.`payent_id`', 'Transporter'],
        ['fin_payment_entry_vendor', 'x.jobodr_num', 'm.`vendor_name`', "LEFT JOIN `prj_vendor` m ON x.`vndrnm` = m.`id`", 'x.`subprjct_nm`', 'x.`prjct_name`', 'x.`payent_id`', 'Vendor'],
        // ['fin_payment_entry_charges', 'x.orderno', "CONCAT(x.bank_name, ' - ' ,x.bankacc_no)", "", 'x.`subprjId`', 'x.`prjId`', 'x.`payent_id`', 'Charges'],
        ['fin_payment_entry_fnf', 'NULL', 'm.fullname', "LEFT JOIN `mstr_emp` m ON x.`emp_id` = m.`id`", 'x.`subprj_id`', 'x.`prj_id`', 'x.`parent_id`', 'FNF'],
        // same table, two payment heads (page 1 has both 'HR' and 'Salary Processing')
        ['fin_payment_entry_sal_pro', 'x.month', 'm.fullname', "LEFT JOIN `mstr_emp` m ON x.`benif_acc` = m.`id`", 'x.`sub_projectid`', 'x.`project_id`', 'x.`payent_id`', 'HR'],
        ['fin_payment_entry_sal_pro', 'x.month', 'm.fullname', "LEFT JOIN `mstr_emp` m ON x.`benif_acc` = m.`id`", 'x.`sub_projectid`', 'x.`project_id`', 'x.`payent_id`', 'Salary Processing'],
    ];

    $queries = [];
    foreach ($defs as $d) {
        $queries[] = ledgerBuildPaymentQuery($d[0], $d[1], $d[2], $d[3], $d[4], "{$d[5]} = {$prj_id}", $d[6], $d[7]);
    }
    $allUnion = implode(" UNION ALL ", $queries);

    $sql = "
        SELECT
            sp.`spname` AS AssignSproject,
            A.`InstrumentNo`,
            A.`assignCreto`,
            A.`payent_id`,
            pay.`pmt_no`,
            pay.`preqnum`,
            pay.`orgnsn_name`,
            pay.`trnscto`,
            pay.`trnsc_type`,
            imp.`transac_dt`,
            imp.`transac_amt` AS totalAmnt
        FROM ( {$allUnion} ) AS A
        INNER JOIN `fin_payment_entry` pay ON A.`payent_id` = pay.`id` AND A.`tname` = CONVERT(pay.`trnscto` USING utf8mb4) COLLATE utf8mb4_unicode_ci
        INNER JOIN `fin_banking_imports` imp ON pay.`bnkimprt_id` = imp.`id`
        LEFT JOIN `prj_subproject` sp ON A.`subprj_id` = sp.`id`
        WHERE pay.`pay_approval_stat` = '2'
          AND imp.`transac_dt` >= '{$fromSql}'
          AND imp.`transac_dt` < '{$toSql}'
        GROUP BY pay.`id`
        ORDER BY imp.`id` DESC
    ";

    $res = mysqli_query($con, $sql);
    if (!$res) {
        throw new Exception(mysqli_error($con));
    }

    $rows = [];
    $running = 0;
    while ($r = mysqli_fetch_object($res)) {
        $amt  = (float)($r->totalAmnt ?? 0);
        $type = strtolower($r->trnsc_type ?? '');
        $dr   = ($type == 'debit' || $type == 'online') ? $amt : 0;
        $cr   = $dr ? 0 : $amt;
        $running += $cr - $dr;

        $r->debitVal  = $dr;
        $r->creditVal = $cr;
        $r->runBal    = $running;
        $rows[] = $r;
    }
    return $rows;
}

function ledgerResolveRow($con, $result)
{
    $org_id         = $result->orgnsn_name ?? 0;
    $credit_to      = $result->assignCreto ?? 'Not Available';
    $subProjectName = $result->AssignSproject ?? 'Not Available';
    $inst_no        = $result->InstrumentNo ?? 'Not Available';
    $head           = $result->trnscto ?? 'Not Available';
    $payent_id           = $result->payent_id ?? 'Not Available';

    if ($subProjectName == 'Others') {
        $subProjectName = 'Not Available';
    }

    switch ($head) {
        case 'Bonus':
            $inst_no = getemployeeid($con, $inst_no) ?? 'Not Available';
            break;

        case 'Cheque':
            $reqno = mysqli_real_escape_string($con, (string)$credit_to);
            $chq   = mysqli_fetch_object(mysqli_query($con, "SELECT prps_typ, party_other_nm, party_rl_nm FROM `chqissueentry` WHERE reqno = '$reqno'"));
            if (($chq->prps_typ ?? '') == '0') {
                $credit_to = ($chq->party_other_nm ?? '') ?: 'Not Available';
            } else {
                $pid = (int)($chq->party_rl_nm ?? 0);
                $s   = mysqli_fetch_object(mysqli_query($con, "SELECT supplier_name FROM prj_supplier WHERE `status`='1' AND `id`='$pid'"));
                $credit_to = $s->supplier_name ?? 'Not Available';
            }
            break;

        case 'LC_Processing':
            $lc = mysqli_real_escape_string($con, (string)$credit_to);
            $b  = mysqli_fetch_object(mysqli_query($con, "SELECT bnk.bnkname AS assignCreto FROM fin_lcasgn x LEFT JOIN fin_bank bnk ON x.bnkid = bnk.id WHERE x.lcnumid = '$lc'"));
            $credit_to = $b->assignCreto ?? 'Not Available';
            break;

        case 'Others':
            $pe = mysqli_real_escape_string($con, (string)$credit_to);
            $o  = mysqli_fetch_object(mysqli_query($con, "SELECT x.othrhd, x.particlr FROM fin_payment_entry_others x WHERE x.payent_id = '$pe'"));
            if (!empty($o->particlr) && $o->particlr != 0) {
                $g = mysqli_fetch_object(mysqli_query($con, "SELECT lnkwith, col_nm FROM fin_grouping_subtype WHERE id = '{$o->othrhd}'"));
                if ($g) {
                    $p = mysqli_fetch_object(mysqli_query($con, "SELECT {$g->col_nm} FROM {$g->lnkwith} WHERE id = '{$o->particlr}'"));
                    if ($p) {
                        $credit_to = $p->{$g->col_nm} ?? 'Not Available';
                    }
                }
                $st   = mysqli_fetch_object(mysqli_query($con, "SELECT subtypenm FROM fin_grouping_subtype WHERE id = '{$o->othrhd}'"));
                $head = $st->subtypenm ?? $head;
            }
            break;
    }

    $oid = (int)$org_id;
    $org = mysqli_fetch_object(mysqli_query($con, "SELECT organisation FROM prj_organisation WHERE id = '$oid'"));

    return [
        'org_name'    => $org->organisation ?? '',
        'sub_project' => $subProjectName,
        'credit_to'   => $credit_to,
        'head'        => $head,
        'inst_no'     => $inst_no,
        'payent_id'     => $payent_id,
    ];
}

function ledgerDrCr($amount)
{
    if ($amount < 0) return abs($amount) . ' Dr';
    if ($amount > 0) return abs($amount) . ' Cr';
    return '0';
}
