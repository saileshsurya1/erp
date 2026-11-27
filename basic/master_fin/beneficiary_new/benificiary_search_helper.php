<?php
/**

 *
 * @param  mysqli  $con
 * @param  array   $g   — $_GET
 * @return string       — the WHERE additions (each prefixed with " AND ")
 */
function buildBeneficiaryFilters($con, $g)
{
    $add = '';

    /* ---- 1. Master search (altbsurch) ---- */
    $srch = $g['altbsurch'] ?? '';

    /* Detect DD-MM-YYYY date search — if so, skip the date-range filter */
    $isDateSearch = (bool)preg_match('/^\d{2}-\d{2}-\d{4}$/', $srch);

    /* ---- 2. Date range (skipped when the master search is a date) ---- */
    if (!$isDateSearch) {
        $fdt = $g['from_date'] ?? '';
        $tdt = $g['to_date']   ?? '';
        if ($fdt !== '' && $tdt !== '') {
            $add .= " AND CAST(x.creation_on AS DATE) BETWEEN '"
                  . mysqli_real_escape_string($con, $fdt) . "' AND '"
                  . mysqli_real_escape_string($con, $tdt) . "'";
        } else if ($fdt !== '') {
            $add .= " AND CAST(x.creation_on AS DATE) >= '"
                  . mysqli_real_escape_string($con, $fdt) . "'";
        } else if ($tdt !== '') {
            $add .= " AND CAST(x.creation_on AS DATE) <= '"
                  . mysqli_real_escape_string($con, $tdt) . "'";
        }
    }

    /* ---- 3. Simple dropdown filters ---- */
    foreach ([
        'subtyp_id'    => 'x.subtype',
        'benificry_id' => 'x.beneficiary_nm',
        'account_no'   => 'x.account_no',
        'accunt_type'  => 'x.accunt_type',
        'bnk_nm'       => 'x.banknm',
        'created_by'   => 'x.created_by',
        'status'       => 'x.apvl_status',
    ] as $key => $col) {
        if (!empty($g[$key])) {
            $add .= " AND $col = '" . mysqli_real_escape_string($con, $g[$key]) . "'";
        }
    }

    /* ---- 4. Master search (mirror load_data() exactly) ---- */
    if ($srch !== '') {
        $s  = mysqli_real_escape_string($con, $srch);
        $sl = strtolower($srch);

        /* Beneficiary-name OR-chain — one EXISTS per linked table */
        $ors = [];
        $mq = mysqli_query($con, "SELECT DISTINCT lnkwith, col_nm
                                  FROM fin_grouping_subtype
                                  WHERE lnkwith <> '' AND col_nm <> ''");
        if ($mq) {
            while ($p = mysqli_fetch_object($mq)) {
                if (!preg_match('/^[a-zA-Z0-9_]+$/', $p->lnkwith)) continue;
                if (!preg_match('/^[a-zA-Z0-9_]+$/', $p->col_nm))  continue;
                $ors[] = "EXISTS (SELECT 1 FROM `{$p->lnkwith}` b
                                  WHERE b.id = x.beneficiary_nm
                                    AND b.`{$p->col_nm}` LIKE '%$s%')";
            }
        }
        $beneOr = implode(' OR ', $ors);

        $dateExpr = $isDateSearch
            ? "DATE_FORMAT(x.creation_on, '%d-%m-%Y') = '$s'"
            : '';

        $add .= " AND (" .
            "x.account_no LIKE '%$s%' " .
            "OR x.banknm LIKE '%$s%' " .
            "OR z.fullname LIKE '%$s%' " .
            "OR y.subtypenm LIKE '%$s%' " .
            "OR x.benecode LIKE '%$s%' " .
            "OR x.from_where LIKE '%$s%' " .
            "OR x.api_message LIKE '%$s%' " .
            "OR x.import_id LIKE '%$s%' " .
            "OR x.bulk_beneficiary_nm_un LIKE '%$s%' " .
            "OR x.domtic_ifsc LIKE '%$s%' " .
            "OR x.swift_code LIKE '%$s%' " .
            ($beneOr   ? "OR ($beneOr) " : '') .
            ($dateExpr ? "OR $dateExpr " : '') .
            "OR EXISTS (SELECT 1
                        FROM hr_employee_service_register esr
                        JOIN mstr_emp me
                          ON (me.id = esr.emp_name AND esr.ref_id = 0)
                          OR (me.mstr_ref_id = esr.ref_id AND esr.ref_id <> 0)
                        WHERE me.id = x.beneficiary_nm
                          AND esr.employee_id LIKE '%$s%') " .
            ")";

        /* Pseudo employee-code prefixes */
        if (strpos($sl, 'erpsup_') === 0) {
            $id = substr($sl, 7);
            if (ctype_digit($id)) $add .= " AND x.beneficiary_nm = '$id' AND y.lnkwith = 'prj_supplier'";
        } else if (strpos($sl, 'erpven_') === 0) {
            $id = substr($sl, 7);
            if (ctype_digit($id)) $add .= " AND x.beneficiary_nm = '$id' AND y.lnkwith = 'prj_vendor'";
        } else if (strpos($sl, 'erptra_') === 0) {
            $id = substr($sl, 7);
            if (ctype_digit($id)) $add .= " AND x.beneficiary_nm = '$id' AND y.lnkwith = 'prj_transport'";
        } else if (strpos($sl, 'erpcus_') === 0) {
            $id = substr($sl, 7);
            if (ctype_digit($id)) $add .= " AND x.beneficiary_nm = '$id' AND y.lnkwith = 'fin_customers'";
        } else if (strpos($sl, 'erpoth_') === 0) {
            $id = substr($sl, 7);
            if (ctype_digit($id)) $add .= " AND x.beneficiary_nm = '$id' AND y.lnkwith = 'prj_creditor'";
        }
    }

    return $add;
}