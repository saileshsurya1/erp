<?php
$_SERVER['HTTP_HOST'] = 'localhost';
require_once __DIR__ . '/../basic/config.php';

$sql = "SELECT 
            o.organisation,
            p.id AS project_id, p.pname AS project_name,
            sp.id AS subproject_id, sp.spname AS subproject_name,
            st.id AS state_id, st.sname AS state_name,
            d.id AS dist_id, d.distname AS dist_name,
            b.id AS block_id, b.blockname AS block_name,
            gp.id AS gp_id, gp.gpname AS gp_name,
            m.operatorid, m.operatorname, m.operatorcontact
        FROM prj_optr_master m
        JOIN prj_optr_prjdetails pd ON m.operatorid = pd.optrid
        JOIN prj_project p ON pd.prjid = p.id
        LEFT JOIN prj_organisation o ON p.ptype_org = o.id
        JOIN prj_subproject sp ON pd.subprjid = sp.id
        JOIN prj_state st ON pd.stateid = st.id
        JOIN prj_district d ON pd.distid = d.id
        JOIN prj_block b ON pd.blockid = b.id
        JOIN prj_gpanchayat gp ON pd.gpid = gp.id
        WHERE m.approvalstatus = '1' AND m.status = '1'
          AND p.status = '1' AND sp.status = '1'
        LIMIT 10";

$res = mysqli_query($con, $sql);
$data = [];
while ($row = mysqli_fetch_assoc($res)) {
    // Check if operator has paid history
    $optrid = $row['operatorid'];
    $qPaid = mysqli_query($con, "SELECT COUNT(*) as cnt FROM prj_optr_payrqst WHERE operatorid='$optrid'");
    $rPaid = mysqli_fetch_assoc($qPaid);
    $row['paid_count'] = $rPaid['cnt'];

    // Check individual rate
    $qRate = mysqli_query($con, "SELECT optrcost, fromdate, todate FROM fin_individual_operator_rate WHERE optrid='$optrid' AND aprvstatus='1' AND is_renew='1' LIMIT 1");
    if ($rRate = mysqli_fetch_assoc($qRate)) {
        $row['rate_source'] = "Individual Rate: Rs. " . $rRate['optrcost'] . " (From: {$rRate['fromdate']} To: {$rRate['todate']})";
    } else {
        $qPRate = mysqli_query($con, "SELECT optrcost FROM prj_optr_rate WHERE projectid='{$row['project_id']}' AND subprojectid='{$row['subproject_id']}' AND status='1' LIMIT 1");
        if ($rPRate = mysqli_fetch_assoc($qPRate)) {
            $row['rate_source'] = "Project Rate: Rs. " . $rPRate['optrcost'];
        } else {
            $row['rate_source'] = "No rate defined";
        }
    }

    $data[] = $row;
}

echo json_encode($data, JSON_PRETTY_PRINT);
