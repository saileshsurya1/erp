<?php
$_SERVER['HTTP_HOST'] = 'localhost';
require_once __DIR__ . '/../basic/config.php';

$sql = "
    SELECT 
        m.operatorid, m.operatorname,
        p.pname AS project_name, p.ptype_org,
        sp.spname AS subproject_name,
        st.sname AS state_name,
        d.distname AS dist_name,
        b.blockname AS block_name,
        gp.gpname AS gp_name,
        ir.optrrate, ir.fromdate, ir.todate
    FROM fin_individual_operator_rate ir
    JOIN prj_optr_master m ON ir.operatorid = m.operatorid
    JOIN prj_optr_prjdetails c ON m.operatorid = c.optrid
    JOIN prj_project p ON ir.projectid = p.id
    JOIN prj_subproject sp ON ir.subprojectid = sp.id
    JOIN prj_state st ON ir.stateid = st.id
    JOIN prj_district d ON ir.distid = d.id
    JOIN prj_block b ON ir.blockid = b.id
    JOIN prj_gpanchayat gp ON ir.gpid = gp.id
    WHERE ir.aprvstatus = '1' AND ir.is_renew = '1'
      AND m.approvalstatus = '1' AND m.status = '1'
    LIMIT 5
";

$res = mysqli_query($con, $sql);
if ($res && mysqli_num_rows($res) > 0) {
    while ($r = mysqli_fetch_assoc($res)) {
        $orgQ = mysqli_query($con, "SELECT organisation FROM prj_organisation WHERE id='{$r['ptype_org']}'");
        $o = $orgQ ? mysqli_fetch_assoc($orgQ) : null;
        $r['organisation'] = $o ? $o['organisation'] : 'N/A';
        print_r($r);
    }
} else {
    echo "No approved individual rate records found.\n";
}
