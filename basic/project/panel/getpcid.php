<?php
// Database connection (include your DB config file)
include("../../config.php");

if (isset($_POST['p_id']) && isset($_POST['sp_id'])) {
    $id = $_POST['p_id'];
    $spid = $_POST['sp_id'];

    // Query to fetch project coordinators based on the project and sub-project ID
    $sql_fetchs = mysqli_query($con, "SELECT DISTINCT x.`project_crdntr` 
                                       FROM `prj_manpower` x, `prj_order` b, `prj_project` y, `prj_order_details` z 
                                       WHERE b.`project_name` = '$id' 
                                       AND x.`prj_id` = b.`id` 
                                       AND b.`project_name` = y.`id` 
                                       AND x.`status` = '1' 
                                       AND z.`unique_id` = b.`unique_id` 
                                       AND z.`sp_name` = '$spid'");

    // Initialize arrays
    $coordinatorNames = [];
    $coordinatorIds = [];

    // Debugging: Check if query succeeded
    if (!$sql_fetchs) {
        die("Query failed: " . mysqli_error($con));
    }

    // Fetch project manager and coordinator names
    while ($fetchs = mysqli_fetch_object($sql_fetchs)) {
        // Get project coordinators
        $project_crdntr_ids = $fetchs->project_crdntr;
        $coordinator_ids_array = explode(',', $project_crdntr_ids);

        foreach ($coordinator_ids_array as $coordinator_id) {
            $getprj_co = mysqli_query($con, "SELECT id, fullname FROM mstr_emp WHERE id = '$coordinator_id'");
            while ($get_co = mysqli_fetch_object($getprj_co)) {
                if (!in_array($get_co->fullname, $coordinatorNames)) {
                    $coordinatorNames[] = $get_co->fullname;
                    $coordinatorIds[] = $get_co->id;
                }
            }
        }
    }

    // Output the select options in JSON format
    $response = [];
    if (!empty($coordinatorNames)) {
        foreach ($coordinatorNames as $key => $name) {
            $response[] = [
                'id' => $coordinatorIds[$key],
                'name' => $name
            ];
        }
    }
    echo json_encode($response); // Return as JSON response
} else {
    echo json_encode([]);
}
?>
