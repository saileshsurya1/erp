<?php
$_SERVER['HTTP_HOST'] = 'localhost';
require_once __DIR__ . '/../basic/config.php';

$sql = "SELECT 
            p.id AS project_id, p.pname AS project_name, p.ptype_org,
            sp.id AS subproject_id, sp.spname AS subproject_name,
            st.id AS state_id, st.sname AS state_name,
            d.id AS dist_id, d.distname AS dist_name,
            b.id AS block_id, b.blockname AS block_name,
            gp.id AS gp_id, gp.gpname AS gp_name,
            m.operatorid, m.operatorname
        FROM prj_optr_master m
        JOIN prj_optr_prjdetails pd ON m.operatorid = pd.optrid
        JOIN prj_project p ON pd.prjid = p.id
        JOIN prj_subproject sp ON pd.subprjid = sp.id
        JOIN prj_state st ON pd.stateid = st.id
        JOIN prj_district d ON pd.distid = d.id
        JOIN prj_block b ON pd.blockid = b.id
        JOIN prj_gpanchayat gp ON pd.gpid = gp.id
        WHERE m.approvalstatus = '1' AND m.status = '1'
        LIMIT 5";

$res = mysqli_query($con, $sql);
if (!$res) {
    echo "SQL Error: " . mysqli_error($con) . "\n";
    exit;
}

$rows = [];
while ($row = mysqli_fetch_assoc($res)) {
    // Fetch org name
    $orgQ = mysqli_query($con, "SELECT organisation FROM prj_organisation WHERE id='{$row['ptype_org']}'");
    $orgR = $orgQ ? mysqli_fetch_assoc($orgQ) : null;
    $row['organisation'] = $orgR ? $orgR['organisation'] : 'N/A';
    
    // Check if has rate in prj_optr_rate or fin_individual_operator_rate
    $qIndRate = mysqli_query($con, "SELECT optrcost, fromdate, todate FROM fin_individual_operator_rate WHERE optrid='{$row['operatorid']}' AND aprvstatus='1' AND is_renew='1' LIMIT 1");
    if ($rIndRate = mysqli_fetch_assoc($qIndRate)) {
        $row['rate_info'] = "Individual Rate: Rs. " . $rIndRate['optrcost'] . " (Valid: {$rIndRate['fromdate']} to {$rIndRate['todate']})";
    } else {
        $qPRate = mysqli_query($con, "SELECT optrcost FROM prj_optr_rate WHERE projectid='{$row['project_id']}' AND subprojectid='{$row['subproject_id']}' AND status='1' LIMIT 1");
        if ($rPRate = mysqli_fetch_assoc($qPRate)) {
            $row['rate_info'] = "Project Rate: Rs. " . $rPRate['optrcost'];
        } else {
            $row['rate_info'] = "No Rate configured";
        }
    }

    // Check payment history
    $qPaid = mysqli_query($con, "SELECT COUNT(*) as cnt, COALESCE(SUM(totalamnt),0) as total FROM prj_optr_payrqst WHERE operatorid='{$row['operatorid']}'");
    $rPaid = mysqli_fetch_assoc($qPaid);
    $row['payment_history'] = "{$rPaid['cnt']} requests, Total: Rs. " . number_format($rPaid['total'], 2);

    $rows[] = $row;
}

print_r($rows);
