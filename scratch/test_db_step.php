<?php
$_SERVER['HTTP_HOST'] = 'localhost';
require_once __DIR__ . '/../basic/config.php';

$res = mysqli_query($con, "
    SELECT 
        m.operatorid, m.operatorname,
        p.id AS project_id, p.pname, p.ptype_org,
        sp.id AS subproject_id, sp.spname,
        st.id AS state_id, st.sname,
        d.id AS dist_id, d.distname,
        b.id AS block_id, b.blockname,
        gp.id AS gp_id, gp.gpname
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
    LIMIT 15
");

if (!$res) {
    echo "Query error: " . mysqli_error($con) . "\n";
    exit;
}

$count = 0;
while ($r = mysqli_fetch_assoc($res)) {
    $count++;
    // Get org name
    $orgQ = mysqli_query($con, "SELECT organisation FROM prj_organisation WHERE id='{$r['ptype_org']}'");
    $orgName = ($orgQ && $o = mysqli_fetch_assoc($orgQ)) ? $o['organisation'] : 'N/A';
    
    // Check rate
    $rateInfo = "N/A";
    $qInd = mysqli_query($con, "SELECT optrcost, fromdate, todate FROM fin_individual_operator_rate WHERE optrid='{$r['operatorid']}' AND aprvstatus='1' AND is_renew='1' LIMIT 1");
    if ($qInd && $ind = mysqli_fetch_assoc($qInd)) {
        $rateInfo = "Individual Rate: Rs. " . number_format($ind['optrcost'], 2) . " (Validity: " . $ind['fromdate'] . " to " . $ind['todate'] . ")";
    } else {
        $qPrj = mysqli_query($con, "SELECT optrcost FROM prj_optr_rate WHERE projectid='{$r['project_id']}' AND subprojectid='{$r['subproject_id']}' AND status='1' LIMIT 1");
        if ($qPrj && $prj = mysqli_fetch_assoc($qPrj)) {
            $rateInfo = "Project Rate: Rs. " . number_format($prj['optrcost'], 2);
        }
    }

    // Check payment history
    $qPmt = mysqli_query($con, "SELECT COUNT(*) as cnt, COALESCE(SUM(totalamnt),0) as tot FROM prj_optr_payrqst WHERE operatorid='{$r['operatorid']}'");
    $pmt = mysqli_fetch_assoc($qPmt);
    $paidStr = $pmt['cnt'] > 0 ? "{$pmt['cnt']} requests (Total: Rs. " . number_format($pmt['tot'], 2) . ")" : "No previous requests (Fresh)";

    echo "OPTION #$count:\n";
    echo "  Organisation: " . $orgName . "\n";
    echo "  Project Name: " . $r['pname'] . "\n";
    echo "  Sub Project:  " . $r['spname'] . "\n";
    echo "  State:        " . $r['sname'] . "\n";
    echo "  District:     " . $r['distname'] . "\n";
    echo "  Block:        " . $r['blockname'] . "\n";
    echo "  GP:           " . $r['gpname'] . "\n";
    echo "  Operator:     " . $r['operatorname'] . " (" . $r['operatorid'] . ")\n";
    echo "  Rate:         " . $rateInfo . "\n";
    echo "  History:      " . $paidStr . "\n";
    echo "---------------------------------------------------------\n";
}

if ($count === 0) {
    echo "No matching operators found with active rates.\n";
}
