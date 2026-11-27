<?php
    include('../../config.php');

    if(isset($_POST['project'])){
        $project = $_POST['project'];

    $option .= '<option value="">--Select Subproject--</option>';
        $query = mysqli_query($con,"SELECT id,`spname` FROM prj_subproject WHERE pid = '$project'");
        if(mysqli_num_rows($query) > 0){
            while($row = mysqli_fetch_object($query)){
                $option .= '<option value="'.$row->id.'">'.$row->spname.'</option>';
            }
        }

        $get_org = mysqli_query($con,"SELECT o.id, o.organisation FROM prj_organisation o LEFT JOIN prj_project p ON o.id = p.ptype_org  WHERE p.id='$project'");
        $fetch_org = mysqli_fetch_assoc($get_org);

        echo json_encode([
            'subproject'   => $option,
            'organisation' => $fetch_org['organisation'],
            'org_id'       => $fetch_org['id']
        ]);
        
    }
?>