<?php
$_SERVER['HTTP_HOST'] = 'localhost';
require_once __DIR__ . '/../basic/config.php';

$sql = "
    SELECT 
        m.operatorid, m.operatorname, m.operatorcontact,
        p.id AS project_id, p.pname AS project_name, p.ptype_org,
        sp.id AS subproject_id, sp.spname AS subproject_name,
        st.id AS state_id, st.sname AS state_name,
        d.id AS dist_id, d.distname AS dist_name,
        b.id AS block_id, b.blockname AS block_name,
        gp.id AS gp_id, gp.gpname AS gp_name
    FROM prj_optr_master m
    JOIN prj_optr_prjdetails c ON m.operatorid = c.optrid
    JOIN prj_project p ON c.prjid = p.id
    JOIN prj_subproject sp ON c.subprjid = sp.id
    JOIN prj_state st ON c.stateid = st.id
    JOIN prj_district d ON c.distid = d.id
    JOIN prj_block b ON c.blockid = b.id
    JOIN prj_gpanchayat gp ON c.gpid = gp.id
    WHERE m.approvalstatus = '1' AND m.status = '1'
      AND p.status = '1'
      AND p.id IN (
          SELECT projectid FROM prj_optr_rate WHERE status = '1' AND aprvstatus = '2'
          UNION
          SELECT projectid FROM fin_individual_operator_rate WHERE aprvstatus = '1' AND is_renew = '1'
      )
    LIMIT 25
";

$res = mysqli_query($con, $sql);
if (!$res) {
    echo "Query error: " . mysqli_error($con) . "\n";
    exit;
}

$samples = [];
while ($r = mysqli_fetch_assoc($res)) {
    // Org name
    $orgQ = mysqli_query($con, "SELECT organisation FROM prj_organisation WHERE id='{$r['ptype_org']}'");
    $orgName = ($orgQ && $o = mysqli_fetch_assoc($orgQ)) ? $o['organisation'] : 'N/A';

    // Rate
    $rateSource = "Default Rate";
    $rateAmt = "0.00";
    $qInd = mysqli_query($con, "SELECT optrrate, fromdate, todate FROM fin_individual_operator_rate WHERE operatorid='{$r['operatorid']}' AND aprvstatus='1' AND is_renew='1' LIMIT 1");
    if ($qInd && $ind = mysqli_fetch_assoc($qInd)) {
        $rateSource = "Individual Operator Rate (Valid: {$ind['fromdate']} to {$ind['todate']})";
        $rateAmt = number_format($ind['optrrate'], 2);
    } else {
        $qPrj = mysqli_query($con, "SELECT optrrate FROM prj_optr_rate WHERE projectid='{$r['project_id']}' AND subprojectid='{$r['subproject_id']}' AND status='1' LIMIT 1");
        if ($qPrj && $prj = mysqli_fetch_assoc($qPrj)) {
            $rateSource = "Project / Subproject Rate";
            $rateAmt = number_format($prj['optrrate'], 2);
        }
    }

    // Payment history
    $qPmt = mysqli_query($con, "SELECT COUNT(*) as cnt, COALESCE(SUM(totalamnt),0) as tot FROM prj_optr_payrqst WHERE operatorid='{$r['operatorid']}'");
    $pmt = mysqli_fetch_assoc($qPmt);
    $history = ($pmt['cnt'] > 0) ? "{$pmt['cnt']} previous requests (Total: Rs. " . number_format($pmt['tot'], 2) . ")" : "Fresh Operator (No previous requests)";

    $samples[] = [
        'org' => $orgName,
        'project' => $r['project_name'],
        'subproject' => $r['subproject_name'],
        'state' => $r['state_name'],
        'district' => $r['dist_name'],
        'block' => $r['block_name'],
        'gp' => $r['gp_name'],
        'optr_name' => $r['operatorname'],
        'optr_id' => $r['operatorid'],
        'contact' => $r['operatorcontact'],
        'rate' => "Rs. $rateAmt ($rateSource)",
        'history' => $history
    ];
}

echo json_encode($samples, JSON_PRETTY_PRINT);
