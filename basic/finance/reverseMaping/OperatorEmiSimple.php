<?php
// Simple helper functions for Operator Reverse Mapping (head_id = 160)

function getOperatorCodeById($con, $prtclrId)
{
    $prtclrId = (int)$prtclrId;
    $q = mysqli_query($con, "SELECT operatorid FROM prj_optr_master WHERE id = '$prtclrId' LIMIT 1");
    if ($q && mysqli_num_rows($q) > 0) {
        $row = mysqli_fetch_assoc($q);
        return $row['operatorid'];
    }
    return '';
}

function getOperatorEmiAmounts($con, $prtclrId, $optrCode, $emiCode, $emiMonth, $emiYear, $totalEmi, $revmapEditId = '')
{
    $prtclrId = (int)$prtclrId;
    $optrCode = mysqli_real_escape_string($con, $optrCode);
    $emiCode  = mysqli_real_escape_string($con, $emiCode);
    $emiMonth = (int)$emiMonth;
    $emiYear  = (int)$emiYear;
    $totalEmi = (float)$totalEmi;

    $paidAmt = 0;
    $inprocessAmt = 0;

    // 1. Check previous Operator Reverse Mappings for this exact EMI code
    $editCond = '';
    if ($revmapEditId != '') {
        $revmapEditId = (int)$revmapEditId;
        $editCond = " AND x.id != '$revmapEditId' ";
    }

    $qRev = mysqli_query($con, "SELECT x.payrqId, x.pr_num, x.status, r.mapping_amount
        FROM fin_reversMapping_dtlsp r
        INNER JOIN fin_reversMappingsp x ON x.id = r.revmapId
        WHERE x.isRequired = '1'
          AND x.othrhead = '160'
          AND x.status != '6'
          AND x.prtclrId = '$prtclrId'
          AND r.mapto_no = '$emiCode'
          $editCond");

    if ($qRev) {
        while ($rev = mysqli_fetch_assoc($qRev)) {
            $mapAmt = (float)$rev['mapping_amount'];
            $revPayReqId = mysqli_real_escape_string($con, $rev['payrqId']);
            $isPaidInBank = false;

            // Check if this approved reverse mapping payment is assigned and approved in bank entry
            if ($rev['status'] == '1') {
                $qBank = mysqli_query($con, "SELECT b.pay_approval_stat
                    FROM fin_payment_entry_others a
                    INNER JOIN fin_payment_entry b ON b.id = a.payent_id
                    WHERE a.othrhd = '160'
                      AND a.pay_rqst_id = '$revPayReqId'
                      AND b.pay_approval_stat NOT IN ('3','6')
                    LIMIT 1");

                if ($qBank && mysqli_num_rows($qBank) > 0) {
                    $bankRow = mysqli_fetch_assoc($qBank);
                    if ($bankRow['pay_approval_stat'] == '2') {
                        $isPaidInBank = true;
                    }
                }
            }

            if ($isPaidInBank) {
                $paidAmt += $mapAmt;
            } else {
                $inprocessAmt += $mapAmt;
            }
        }
    }

    // 2. Check Operator Payment Requests that have this exact Month and Year
    $mPad = str_pad($emiMonth, 2, '0', STR_PAD_LEFT);
    $mName = date('F', mktime(0, 0, 0, $emiMonth, 1, $emiYear));
    $mFrom = sprintf('%04d-%02d-01', $emiYear, $emiMonth);
    $mTo   = date('Y-m-t', strtotime($mFrom));

    $qOptr = mysqli_query($con, "SELECT u.totalamnt, u.payment_status AS u_pay_sts, u.opr_bank_payment_sts,
            z.payreq_status, z.payment_status AS z_pay_sts, z.bank_payment_sts
        FROM prj_optr_payrqst u
        INNER JOIN fin_all_pay_request z ON z.pay_request_id = u.pay_request_id
        WHERE (u.operatorid = '$optrCode' OR u.operatorid = '$prtclrId')
          AND z.payreq_status != '6'
          AND (
              (u.payment_year = '$emiYear' AND (
                  u.payment_month = '$mPad'
                  OR u.payment_month = '$emiMonth'
                  OR LOWER(u.payment_month) = LOWER('$mName')
              ))
              OR (
                  (u.payment_year IS NULL OR u.payment_year = '' OR u.payment_year = '0')
                  AND u.fromdate IS NOT NULL
                  AND u.fromdate != ''
                  AND u.fromdate != '0000-00-00'
                  AND u.todate IS NOT NULL
                  AND u.todate != ''
                  AND u.todate != '0000-00-00'
                  AND u.fromdate <= '$mTo'
                  AND u.todate >= '$mFrom'
              )
          )");

    if ($qOptr) {
        while ($opRow = mysqli_fetch_assoc($qOptr)) {
            $reqAmt = (float)$opRow['totalamnt'];
            $isPaid = false;

            if ($opRow['payreq_status'] == '1') {
                if (
                    $opRow['u_pay_sts'] == '2'
                    || $opRow['opr_bank_payment_sts'] == '1'
                    || $opRow['bank_payment_sts'] == '1'
                    || $opRow['z_pay_sts'] == '2'
                ) {
                    $isPaid = true;
                }
            }

            if ($isPaid) {
                $paidAmt += $reqAmt;
            } else {
                $inprocessAmt += $reqAmt;
            }
        }
    }

    $balanceAmt = $totalEmi - ($paidAmt + $inprocessAmt);

    return array(
        'total_emi' => $totalEmi,
        'paid_amt' => $paidAmt,
        'inprocess_amt' => $inprocessAmt,
        'balance_amt' => $balanceAmt
    );
}

// Legacy operator requests that have NO month/year or date range saved (for info note only)
function getOperatorLegacyTotals($con, $prtclrId, $optrCode)
{
    $prtclrId = (int)$prtclrId;
    $optrCode = mysqli_real_escape_string($con, $optrCode);
    $legacyPaid = 0;
    $legacyInprocess = 0;

    $q = mysqli_query($con, "SELECT u.totalamnt, u.payment_status AS u_pay_sts, u.opr_bank_payment_sts,
            z.payreq_status, z.payment_status AS z_pay_sts, z.bank_payment_sts
        FROM prj_optr_payrqst u
        INNER JOIN fin_all_pay_request z ON z.pay_request_id = u.pay_request_id
        WHERE (u.operatorid = '$optrCode' OR u.operatorid = '$prtclrId')
          AND z.payreq_status != '6'
          AND (u.payment_year IS NULL OR u.payment_year = '' OR u.payment_year = '0')
          AND (u.fromdate IS NULL OR u.fromdate = '' OR u.fromdate = '0000-00-00')");

    if ($q) {
        while ($row = mysqli_fetch_assoc($q)) {
            $amt = (float)$row['totalamnt'];
            if (
                $row['payreq_status'] == '1' && (
                    $row['u_pay_sts'] == '2'
                    || $row['opr_bank_payment_sts'] == '1'
                    || $row['bank_payment_sts'] == '1'
                    || $row['z_pay_sts'] == '2'
                )
            ) {
                $legacyPaid += $amt;
            } else {
                $legacyInprocess += $amt;
            }
        }
    }

    return array(
        'legacy_paid' => $legacyPaid,
        'legacy_inprocess' => $legacyInprocess
    );
}
?>
