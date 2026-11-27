<?php
require_once('../../config.php');

if (isset($_POST['p_id'])) {
    $project_id = $_POST['p_id'];
    
    // Get subprojects
    $subOptions = "<option value=''>--Select Sub Project--</option>";
    $query = "SELECT * FROM prj_subproject WHERE pid = $project_id AND `status`='1'";
    $result = mysqli_query($con, $query);

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $subOptions .= "<option value='" . $row['id'] . "'>" . $row['spname'] . "</option>";
        }
    } else {
        $subOptions .= "<option value=''>No Subprojects Found</option>";
    }

    // Get organisation name and id
    $orgName = '';
    $orgId = '';
    $orgquery = "SELECT o.id, o.organisation 
                 FROM prj_organisation o 
                 INNER JOIN prj_project p ON o.id = p.ptype_org 
                 WHERE p.id = $project_id 
                 "; 
    $orgResult = mysqli_query($con, $orgquery);
    if ($orgRow = mysqli_fetch_assoc($orgResult)) {
        $orgName = $orgRow['organisation'];
        $orgId = $orgRow['id'];
    }

    echo json_encode([
        'subproject' => $subOptions,
        'organisation' => $orgName,
        'organisation_id' => $orgId
    ]);
}
?>
