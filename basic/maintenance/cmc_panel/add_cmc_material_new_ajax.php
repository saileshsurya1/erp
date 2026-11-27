<?php
require_once('../../config.php');
if (isset($_POST['p_id'])) {
    $project_id = $_POST['p_id'];
     
  $query = "SELECT * FROM prj_subproject WHERE pid = $project_id  AND status='1'";
    $result = mysqli_query($con, $query);

    echo "<option value=''>--Select Sub Project--</option>";
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<option value='" . $row['id'] . "'>" . $row['spname'] . "</option>";
        }
    }else {
        echo "<option value=''>No Subprojects Found</option>";
    }
}
?>




