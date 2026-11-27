<?php
// Include the authentication file and database connection
require_once('../../auth.php');
require_once('../../config.php');

if (isset($_POST['id'])) {
    $mtrl_id = $_POST['id'];
    // Define the query to fetch material rate details along with approval type
    $ftqry = "
        SELECT 
    a.`matid`, 
    a.`rate`, 
    z.`created_on`, 
    CASE 
        WHEN z.`supl_name` REGEXP '^[0-9]+$' THEN ps.`supplier_name` 
        ELSE z.`supl_name` 
    END AS getsup,
    z.`prj_id`, 
    IF(z.status = '1', 'CS Approval', '') AS approval, 
    z.`rfq_no`
FROM 
    `prj_cs_approval` x
JOIN 
    `prj_cs_approval_msg` y ON x.`rfq_no` = y.`rfq_no`
JOIN 
    `prj_cs_quotation` z ON z.`quote_no` = y.`quote_no`
JOIN 
    `prj_cs_quotation_material` a ON z.`unique_id` = a.`unique_id`
LEFT JOIN 
    `pur_supplier` ps ON z.`supl_name` = ps.`id`
WHERE 
    x.`status` = '1' 
    AND a.`matid` = '$mtrl_id' 
    AND y.`id` IN (SELECT MAX(`id`) FROM `prj_cs_approval_msg` GROUP BY `rfq_no`)

UNION ALL

SELECT 
    t.`material_id` AS matid, 
    t.`rate`, 
    s.`created_on`, 
    CASE 
        WHEN s.`supplier` REGEXP '^[0-9]+$' THEN ps.`supplier_name` 
        ELSE s.`supplier` 
    END AS getsup,
    s.`prj_id`, 
    IF(s.status = '1', 'Rate Request Approval', '') AS approval, 
    s.`req_no_rr` AS rfq_no
FROM 
    `pur_rate_request` s
JOIN 
    `pur_rate_request_materials` t ON s.`unique_id` = t.`unique_id`
LEFT JOIN 
    `pur_supplier` ps ON s.`supplier` = ps.`id`
WHERE 
    s.`no_of_stgs` = s.`current_no_of_stages` 
    AND t.`material_id` = '$mtrl_id' 
    AND s.`status` = '1';

    ";

    $result = mysqli_query($con, $ftqry);

    if ($result && mysqli_num_rows($result) > 0) {
        $data = [];
        $i = 1;

        while ($fetchs = mysqli_fetch_object($result)) {
            // Get project name
            $prj_query = mysqli_query($con, "SELECT `pname` FROM `prj_project` WHERE `id` = " . $fetchs->prj_id);
            $project = mysqli_fetch_object($prj_query);

            $mat_query = mysqli_query($con, "SELECT `material_name` FROM `prj_material` WHERE `id` = " . $fetchs->matid);
            $mat = mysqli_fetch_object($mat_query);

            // Generate URL based on the approval type
            if ($fetchs->approval == "CS Approval") {
                $openurl = SITE_URL . "/basic/purchase/panel/cs_rqst_viewcs.php?rfq_no=" . $fetchs->rfq_no;
            } else if ($fetchs->approval == "Rate Request Approval") {
                $ft_qry = mysqli_query($con, "SELECT id FROM pur_rate_request WHERE req_no_rr= '$fetchs->rfq_no'");
                $fetch2 = mysqli_fetch_object($ft_qry);
                $openurl = SITE_URL . "/basic/purchase/panel/view_rate_rqst.php?id=" . $fetch2->id;
            }

            $data[] = [
                'sl_no' => $i,
                'material_name' => $mat->material_name,
                'date' => date('d/m/Y h:i A', strtotime($fetchs->created_on)),
                'rate' => $fetchs->rate,
                'supplier_name' => $fetchs->getsup,
                'project_name' => $project->pname ?? 'N/A',
                'approval' => $fetchs->approval,
                'openurl' => $openurl // Pass the URL here
            ];

            $i++;
        }

        // Return data as JSON
        echo json_encode(['status' => 'success', 'data' => $data]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'No data found for the given Material.']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request parameters.']);
}

mysqli_close($con);
?>
